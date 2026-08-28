<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\Document;
use App\Models\KnowledgeBase;
use App\Models\User;
use App\Services\Embeddings\EmbeddingGeneratorService;
use App\Services\RAG\ChunkingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin User
        $user = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrador Agentic RAG',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 2. Create Knowledge Base
        $kb = KnowledgeBase::create([
            'name' => 'Base de Conocimiento de Arquitectura Agentic RAG',
            'description' => 'Documentación sobre Retrieval-Augmented Generation, Laravel 13, Filament v3/v4 y orquestación multi-agente.',
            'embedding_provider' => 'gemini-text-embedding-004',
            'chunk_size' => 400,
            'chunk_overlap' => 50,
        ]);

        // 3. Create Sample Document
        $docText = <<<TEXT
Retrieval-Augmented Generation (RAG) es una técnica avanzada de inteligencia artificial que combina la recuperación de información externa con la generación de lenguaje natural de los modelos LLM.

En la plataforma Agentic RAG Lab construida sobre Laravel 13 y Filament v3/v4, los documentos son ingestados de manera asíncrona mediante trabajos en cola (Queue Jobs). El procesamiento consta de 5 pasos fundamentales: Ingesta, Chunking, Generación de Embeddings, Búsqueda Vectorial por Similitud de Coseno e Inferencia Augmentada.

Filament Panel proporciona la consola de administración donde se registran los Agentes de IA, parametrizando su System Prompt, temperatura y modelos como Gemini 1.5 Flash o GPT-4o. La base de datos relacional almacena el historial de chat, consumo de tokens y registros de auditoría de los agentes en tiempo real.
TEXT;

        $doc = Document::create([
            'knowledge_base_id' => $kb->id,
            'title' => 'Manual de Arquitectura Laravel 13 Agentic RAG.txt',
            'file_path' => 'documents/manual_rag.txt',
            'mime_type' => 'text/plain',
            'file_size' => strlen($docText),
            'status' => 'pending',
        ]);

        // 4. Chunk & Vectorize sample document
        $chunkingService = new ChunkingService();
        $embeddingService = new EmbeddingGeneratorService();

        $chunks = $chunkingService->chunkText($docText, $kb->chunk_size, $kb->chunk_overlap);
        $totalTokens = 0;

        foreach ($chunks as $index => $item) {
            $vector = $embeddingService->generateEmbedding($item['content']);

            $doc->chunks()->create([
                'chunk_index' => $index,
                'content' => $item['content'],
                'embedding' => $vector,
                'token_count' => $item['token_count'],
                'metadata' => ['knowledge_base' => $kb->name],
            ]);

            $totalTokens += $item['token_count'];
        }

        $doc->update([
            'status' => 'indexed',
            'total_chunks' => count($chunks),
            'token_count' => $totalTokens,
        ]);

        // 5. Create Default Agents
        $agentRAG = Agent::create([
            'name' => 'Agente Especialista RAG',
            'slug' => 'especialista-rag',
            'description' => 'Agente diseñado para responder preguntas precisas consultando la base de conocimiento vectorial.',
            'system_prompt' => 'Eres un asistente técnico experto en arquitecturas RAG, Laravel 13 y Filament. Responde con precisión utilizando el contexto proporcionado.',
            'llm_provider' => 'gemini',
            'model_name' => 'gemini-1.5-flash',
            'temperature' => 0.3,
            'top_p' => 0.9,
            'is_active' => true,
        ]);

        $agentRAG->knowledgeBases()->attach($kb->id);

        $agentOrchestrator = Agent::create([
            'name' => 'Agente Orquestador Principal',
            'slug' => 'orquestador-principal',
            'description' => 'Agente supervisor que analiza la intención del usuario y delega sub-tareas a agentes especialistas.',
            'system_prompt' => 'Eres el agente orquestador principal. Analizas las consultas del usuario y coordinas la recuperación de conocimiento y la redacción final.',
            'llm_provider' => 'gemini',
            'model_name' => 'gemini-1.5-flash',
            'temperature' => 0.7,
            'top_p' => 0.95,
            'is_active' => true,
        ]);

        $agentOrchestrator->knowledgeBases()->attach($kb->id);
    }
}
