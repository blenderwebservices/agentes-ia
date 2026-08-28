<?php

namespace App\Services\VectorStore;

use App\Models\DocumentChunk;
use Illuminate\Support\Collection;

class VectorStoreService
{
    /**
     * Perform cosine similarity search on document chunks.
     *
     * @param array<float> $queryEmbedding
     * @param array<int> $knowledgeBaseIds
     * @param int $topK
     * @param float $minSimilarity
     * @return Collection Collection of chunks with added 'similarity_score' attribute
     */
    public function search(array $queryEmbedding, array $knowledgeBaseIds, int $topK = 3, float $minSimilarity = 0.1): Collection
    {
        if (empty($knowledgeBaseIds) || empty($queryEmbedding)) {
            return collect();
        }

        $chunks = DocumentChunk::whereHas('document', function ($q) use ($knowledgeBaseIds) {
            $q->whereIn('knowledge_base_id', $knowledgeBaseIds)
              ->where('status', 'indexed');
        })->get();

        $results = [];

        foreach ($chunks as $chunk) {
            $embedding = $chunk->embedding;
            if (!is_array($embedding) || empty($embedding)) {
                continue;
            }

            $similarity = $this->calculateCosineSimilarity($queryEmbedding, $embedding);

            if ($similarity >= $minSimilarity) {
                $chunk->similarity_score = round($similarity, 4);
                $results[] = $chunk;
            }
        }

        return collect($results)
            ->sortByDesc('similarity_score')
            ->take($topK)
            ->values();
    }

    /**
     * Calculate Cosine Similarity between two numeric vectors.
     */
    public function calculateCosineSimilarity(array $vecA, array $vecB): float
    {
        $count = min(count($vecA), count($vecB));
        if ($count === 0) {
            return 0.0;
        }

        $dotProduct = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        for ($i = 0; $i < $count; $i++) {
            $a = (float) $vecA[$i];
            $b = (float) $vecB[$i];
            $dotProduct += $a * $b;
            $normA += $a * $a;
            $normB += $b * $b;
        }

        if ($normA <= 0 || $normB <= 0) {
            return 0.0;
        }

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }
}
