<?php

namespace App\Services\RAG;

class ChunkingService
{
    /**
     * Chunk text into segments based on size and overlap.
     *
     * @param string $text
     * @param int $chunkSize Approx characters per chunk (default 500)
     * @param int $chunkOverlap Overlapping characters between chunks (default 50)
     * @return array Array of chunk items with ['content' => string, 'token_count' => int]
     */
    public function chunkText(string $text, int $chunkSize = 500, int $chunkOverlap = 50): array
    {
        $text = trim(preg_replace('/\r\n|\r/', "\n", $text));
        if (empty($text)) {
            return [];
        }

        $chunks = [];
        $length = mb_strlen($text);
        $step = max(1, $chunkSize - $chunkOverlap);

        for ($i = 0; $i < $length; $i += $step) {
            $chunkText = trim(mb_substr($text, $i, $chunkSize));
            if (!empty($chunkText)) {
                $chunks[] = [
                    'content' => $chunkText,
                    'token_count' => $this->estimateTokenCount($chunkText),
                ];
            }

            if ($i + $chunkSize >= $length) {
                break;
            }
        }

        return $chunks;
    }

    /**
     * Estimate token count (~4 characters per token average).
     */
    public function estimateTokenCount(string $text): int
    {
        $wordCount = str_word_count($text);
        $charCount = mb_strlen($text);
        return max(1, (int) ceil(($charCount / 4.0 + $wordCount) / 2.0));
    }
}
