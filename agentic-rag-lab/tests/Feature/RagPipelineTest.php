<?php

namespace Tests\Feature;

use App\Models\Agent;
use App\Models\ChatSession;
use App\Models\KnowledgeBase;
use App\Models\User;
use App\Services\RAG\ChunkingService;
use App\Services\RAG\RAGPipelineService;
use App\Services\VectorStore\VectorStoreService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RagPipelineTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_renders_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_chunking_service_splits_text_correctly(): void
    {
        $chunkingService = new ChunkingService();
        $text = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.";

        $chunks = $chunkingService->chunkText($text, 50, 10);

        $this->assertNotEmpty($chunks);
        $this->assertArrayHasKey('content', $chunks[0]);
        $this->assertArrayHasKey('token_count', $chunks[0]);
    }

    public function test_vector_similarity_calculation(): void
    {
        $vectorStore = new VectorStoreService();
        $vecA = [0.5, 0.5, 0.5];
        $vecB = [0.5, 0.5, 0.5];

        $similarity = $vectorStore->calculateCosineSimilarity($vecA, $vecB);

        $this->assertEquals(1.0, round($similarity, 2));
    }

    public function test_rag_pipeline_execution(): void
    {
        $agent = Agent::create([
            'name' => 'Agente Test',
            'slug' => 'agente-test',
            'system_prompt' => 'Eres un agente de prueba.',
            'llm_provider' => 'gemini',
            'model_name' => 'gemini-1.5-flash',
        ]);

        $session = ChatSession::create([
            'agent_id' => $agent->id,
            'title' => 'Sesión de Prueba',
        ]);

        /** @var RAGPipelineService $pipeline */
        $pipeline = app(RAGPipelineService::class);
        $result = $pipeline->runPipeline($agent, $session, '¿Qué es RAG?');

        $this->assertArrayHasKey('message', $result);
        $this->assertDatabaseHas('chat_messages', [
            'chat_session_id' => $session->id,
            'role' => 'assistant',
        ]);
        $this->assertDatabaseHas('agent_logs', [
            'chat_session_id' => $session->id,
        ]);
    }

    public function test_livewire_simulador_renders(): void
    {
        Livewire::test('rag-simulator')
            ->assertSee('Simulador RAG Interactivo');
    }
}
