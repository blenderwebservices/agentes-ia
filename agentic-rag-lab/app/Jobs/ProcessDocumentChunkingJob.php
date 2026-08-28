<?php

namespace App\Jobs;

use App\Models\Document;
use App\Models\DocumentChunk;
use App\Services\Embeddings\EmbeddingGeneratorService;
use App\Services\RAG\ChunkingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser as PdfParser;

class ProcessDocumentChunkingJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Document $document) {}

    public function handle(
        ChunkingService $chunkingService,
        EmbeddingGeneratorService $embeddingService
    ): void {
        $this->document->update(['status' => 'processing']);

        try {
            $text = $this->extractDocumentText();

            if (empty($text)) {
                $this->document->update([
                    'status' => 'failed',
                    'error_message' => 'No se pudo extraer texto del documento subido.',
                ]);
                return;
            }

            $kb = $this->document->knowledgeBase;
            $chunkSize = $kb?->chunk_size ?? 500;
            $chunkOverlap = $kb?->chunk_overlap ?? 50;

            $chunksData = $chunkingService->chunkText($text, $chunkSize, $chunkOverlap);

            // Delete old chunks if re-indexing
            $this->document->chunks()->delete();

            $totalTokens = 0;

            foreach ($chunksData as $index => $chunkItem) {
                $embedding = $embeddingService->generateEmbedding($chunkItem['content']);

                DocumentChunk::create([
                    'document_id' => $this->document->id,
                    'chunk_index' => $index,
                    'content' => $chunkItem['content'],
                    'embedding' => $embedding,
                    'token_count' => $chunkItem['token_count'],
                    'metadata' => [
                        'chunk_length' => strlen($chunkItem['content']),
                        'knowledge_base' => $kb?->name,
                    ],
                ]);

                $totalTokens += $chunkItem['token_count'];
            }

            $this->document->update([
                'status' => 'indexed',
                'total_chunks' => count($chunksData),
                'token_count' => $totalTokens,
                'error_message' => null,
            ]);
        } catch (\Throwable $e) {
            $this->document->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
    }

    private function extractDocumentText(): string
    {
        $filePath = $this->document->file_path;

        if (Storage::disk('public')->exists($filePath)) {
            $fullPath = Storage::disk('public')->path($filePath);
        } else if (file_exists($filePath)) {
            $fullPath = $filePath;
        } else {
            return $this->document->title; // fallback
        }

        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

        if ($extension === 'pdf') {
            try {
                $parser = new PdfParser();
                $pdf = $parser->parseFile($fullPath);
                return $pdf->getText();
            } catch (\Throwable $e) {
                return file_get_contents($fullPath);
            }
        }

        return file_get_contents($fullPath);
    }
}
