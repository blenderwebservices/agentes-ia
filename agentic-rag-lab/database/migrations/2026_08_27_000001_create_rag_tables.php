<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update users table with role
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('admin')->after('email');
            }
        });

        // Create agents table
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->longText('system_prompt');
            $table->string('llm_provider')->default('gemini');
            $table->string('model_name')->default('gemini-1.5-flash');
            $table->decimal('temperature', 2, 1)->default(0.7);
            $table->decimal('top_p', 2, 1)->default(0.9);
            $table->boolean('is_active')->default(true);
            $table->json('tools_config')->nullable();
            $table->timestamps();
        });

        // Create knowledge_bases table
        Schema::create('knowledge_bases', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('embedding_provider')->default('gemini-text-embedding-004');
            $table->integer('chunk_size')->default(500);
            $table->integer('chunk_overlap')->default(50);
            $table->timestamps();
        });

        // Create agent_knowledge_base pivot table
        Schema::create('agent_knowledge_base', function (Blueprint $table) {
            $table->foreignId('agent_id')->constrained()->cascadeOnDelete();
            $table->foreignId('knowledge_base_id')->constrained()->cascadeOnDelete();
            $table->primary(['agent_id', 'knowledge_base_id']);
        });

        // Create documents table
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_base_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('file_path');
            $table->string('mime_type')->default('text/plain');
            $table->integer('file_size')->default(0);
            $table->string('status')->default('pending'); // pending, processing, indexed, failed
            $table->integer('total_chunks')->default(0);
            $table->integer('token_count')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamps();
        });

        // Create document_chunks table
        Schema::create('document_chunks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->integer('chunk_index');
            $table->text('content');
            $table->json('embedding')->nullable();
            $table->integer('token_count')->default(0);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        // Create chat_sessions table
        Schema::create('chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('agent_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->timestamps();
        });

        // Create chat_messages table
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_session_id')->constrained()->cascadeOnDelete();
            $table->string('role'); // system, user, assistant, tool
            $table->longText('content');
            $table->integer('tokens_used')->default(0);
            $table->integer('latency_ms')->default(0);
            $table->json('rag_context')->nullable();
            $table->timestamps();
        });

        // Create agent_logs table
        Schema::create('agent_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_session_id')->constrained()->cascadeOnDelete();
            $table->string('agent_name');
            $table->string('step_type'); // ORCHESTRATION, SEARCH_RETRIEVAL, WRITER_INFERENCE
            $table->json('input_payload')->nullable();
            $table->json('output_payload')->nullable();
            $table->integer('execution_time_ms')->default(0);
            $table->string('status')->default('success'); // success, warning, error
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_logs');
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chat_sessions');
        Schema::dropIfExists('document_chunks');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('agent_knowledge_base');
        Schema::dropIfExists('knowledge_bases');
        Schema::dropIfExists('agents');
        
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};
