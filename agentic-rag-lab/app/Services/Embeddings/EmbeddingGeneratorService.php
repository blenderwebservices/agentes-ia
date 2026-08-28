<?php

namespace App\Services\Embeddings;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EmbeddingGeneratorService
{
    /**
     * Generate embedding vector (default 768 dimensions).
     *
     * @param string $text
     * @param string $provider
     * @return array<float>
     */
    public function generateEmbedding(string $text, string $provider = 'gemini'): array
    {
        $geminiKey = config('services.gemini.api_key', env('GEMINI_API_KEY'));
        $openaiKey = config('services.openai.api_key', env('OPENAI_API_KEY'));

        if ($provider === 'gemini' && !empty($geminiKey)) {
            try {
                $response = Http::withHeaders(['Content-Type' => 'application/json'])
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/text-embedding-004:embedContent?key={$geminiKey}", [
                        'model' => 'models/text-embedding-004',
                        'content' => ['parts' => [['text' => $text]]],
                    ]);

                if ($response->successful()) {
                    $values = $response->json('embedding.values');
                    if (is_array($values)) {
                        return $values;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning("Gemini embedding failed: {$e->getMessage()}. Falling back to deterministic vector.");
            }
        }

        if ($provider === 'openai' && !empty($openaiKey)) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => "Bearer {$openaiKey}",
                    'Content-Type' => 'application/json',
                ])->post('https://api.openai.com/v1/embeddings', [
                    'model' => 'text-embedding-3-small',
                    'input' => $text,
                ]);

                if ($response->successful()) {
                    $values = $response->json('data.0.embedding');
                    if (is_array($values)) {
                        return $values;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning("OpenAI embedding failed: {$e->getMessage()}. Falling back to deterministic vector.");
            }
        }

        // Deterministic pseudo-embedding generator (768 dimensions) for local testing without API keys
        return $this->generateDeterministicVector($text, 768);
    }

    /**
     * Generates a normalized 768-dim float vector based on hashing input text.
     */
    private function generateDeterministicVector(string $text, int $dimensions = 768): array
    {
        $vector = [];
        $hash = md5($text);
        $words = explode(' ', strtolower(preg_replace('/[^\w\s]/', '', $text)));
        
        for ($i = 0; $i < $dimensions; $i++) {
            $char = $hash[$i % strlen($hash)];
            $val = (ord($char) - 96) / 25.0;
            
            // Inject word presence signal
            if (isset($words[$i % max(1, count($words))])) {
                $val += (crc32($words[$i % max(1, count($words))]) % 100) / 200.0;
            }
            
            $vector[] = (float) $val;
        }

        // Normalize vector to unit length
        $norm = sqrt(array_sum(array_map(fn($v) => $v * $v, $vector)));
        if ($norm > 0) {
            $vector = array_map(fn($v) => $v / $norm, $vector);
        }

        return $vector;
    }
}
