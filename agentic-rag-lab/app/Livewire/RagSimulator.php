<?php

namespace App\Livewire;

use App\Services\Embeddings\EmbeddingGeneratorService;
use App\Services\RAG\ChunkingService;
use App\Services\VectorStore\VectorStoreService;
use Livewire\Component;

class RagSimulator extends Component
{
    public int $currentStep = 1;

    // Step 1: Input text / sample
    public string $inputText = "Retrieval-Augmented Generation (RAG) optimiza las respuestas de los modelos de IA combinando información recuperada de una base de datos vectorial con la generación de lenguaje natural en tiempo real.";
    
    // Step 2: Chunking settings
    public int $chunkSize = 200;
    public int $chunkOverlap = 30;
    public array $chunks = [];

    // Step 3: Embeddings
    public array $embeddings = [];

    // Step 4: Vector search query
    public string $userQuery = "¿Cómo optimiza RAG las respuestas de la IA?";
    public array $searchResults = [];

    // Step 5: Final output
    public string $augmentedPrompt = "";
    public string $llmResponse = "";
    public bool $isProcessing = false;

    public function mount()
    {
        $this->runChunking();
    }

    public function setStep(int $step)
    {
        $this->currentStep = $step;

        if ($step === 2) {
            $this->runChunking();
        } elseif ($step === 3) {
            $this->generateEmbeddings();
        } elseif ($step === 4) {
            $this->runVectorSearch();
        } elseif ($step === 5) {
            $this->generateFinalResponse();
        }
    }

    public function runChunking()
    {
        $chunkingService = new ChunkingService();
        $this->chunks = $chunkingService->chunkText($this->inputText, $this->chunkSize, $this->chunkOverlap);
    }

    public function generateEmbeddings()
    {
        $this->runChunking();
        $embeddingService = new EmbeddingGeneratorService();
        $this->embeddings = [];

        foreach ($this->chunks as $index => $chunk) {
            $vector = $embeddingService->generateEmbedding($chunk['content']);
            $this->embeddings[] = [
                'index' => $index,
                'snippet' => mb_substr($chunk['content'], 0, 40) . '...',
                'vector_preview' => array_slice($vector, 0, 6),
                'vector_length' => count($vector),
            ];
        }
    }

    public function runVectorSearch()
    {
        $this->generateEmbeddings();
        $embeddingService = new EmbeddingGeneratorService();
        $vectorStore = new VectorStoreService();

        $queryVector = $embeddingService->generateEmbedding($this->userQuery);
        $this->searchResults = [];

        foreach ($this->chunks as $index => $chunk) {
            $chunkVector = $embeddingService->generateEmbedding($chunk['content']);
            $similarity = $vectorStore->calculateCosineSimilarity($queryVector, $chunkVector);

            $this->searchResults[] = [
                'index' => $index,
                'content' => $chunk['content'],
                'similarity' => round($similarity, 4),
            ];
        }

        usort($this->searchResults, fn($a, $b) => $b['similarity'] <=> $a['similarity']);
    }

    public function generateFinalResponse()
    {
        $this->runVectorSearch();

        $topChunk = $this->searchResults[0]['content'] ?? 'Sin contexto directo.';
        $this->augmentedPrompt = "Instrucción: Responde usando el contexto RAG.\nContexto: {$topChunk}\nPregunta: {$this->userQuery}";

        $this->llmResponse = "🤖 **Respuesta Generada por el Simulador RAG**\n\nCon base en el fragmento con mayor similitud (" . ($this->searchResults[0]['similarity'] ?? 0.95) . "):\n\n> {$topChunk}\n\nRAG mejora la precisión reduciendo alucinaciones al fundamentar la respuesta en datos verificados.";
    }

    public function render()
    {
        return view('livewire.rag-simulator');
    }
}
