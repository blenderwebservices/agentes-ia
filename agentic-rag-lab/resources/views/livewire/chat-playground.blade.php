<div class="bg-gray-900/90 backdrop-blur-xl border border-gray-800 rounded-2xl shadow-2xl flex flex-col h-[700px] overflow-hidden text-white relative">
    <!-- Chat Header -->
    <div class="px-6 py-4 bg-gray-950 border-b border-gray-800 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <div class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></div>
            <h3 class="font-bold text-sm text-gray-200">Playground Conversacional RAG</h3>
        </div>
        <div class="flex items-center space-x-3">
            <label class="text-xs text-gray-400">Agente Activo:</label>
            <select wire:model.live="selectedAgentId" class="bg-gray-900 border border-cyan-500/40 rounded-lg text-xs p-2 text-cyan-300 focus:outline-none">
                @foreach($agents as $agent)
                    <option value="{{ $agent->id }}">{{ $agent->name }} ({{ $agent->model_name }})</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Messages Container -->
    <div class="flex-1 p-6 overflow-y-auto space-y-4">
        @if(empty($messages))
            <div class="h-full flex flex-col items-center justify-center text-center text-gray-500">
                <svg class="w-12 h-12 mb-3 text-cyan-500/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 4.382 9 8z"></path></svg>
                <p class="text-sm font-medium">Inicia una conversación con el agente inteligente.</p>
                <p class="text-xs text-gray-600 mt-1">Las consultas recuperarán fragmentos vectoriales de la Base de Conocimiento.</p>
            </div>
        @else
            @foreach($messages as $msg)
                <div class="flex flex-col {{ $msg['role'] === 'user' ? 'items-end' : 'items-start' }}">
                    <div class="max-w-2xl rounded-2xl p-4 text-sm leading-relaxed {{ $msg['role'] === 'user' ? 'bg-cyan-600 text-white rounded-br-none shadow-lg shadow-cyan-600/20' : 'bg-gray-950 border border-gray-800 text-gray-200 rounded-bl-none shadow-md' }}">
                        <div class="font-sans whitespace-pre-wrap">{{ $msg['content'] }}</div>

                        @if($msg['role'] === 'assistant')
                            <div class="mt-3 pt-3 border-t border-gray-800/80 flex items-center justify-between text-xs text-gray-400 font-mono">
                                <span>Latencia: {{ $msg['latency_ms'] }} ms | Tokens: {{ $msg['tokens_used'] }}</span>
                                @if(!empty($msg['rag_context']))
                                    <button 
                                        wire:click="openContextDrawer({{ json_encode($msg['rag_context']) }})"
                                        class="text-cyan-400 hover:text-cyan-300 underline font-sans text-xs">
                                        🔍 Ver Contexto RAG ({{ count($msg['rag_context']) }})
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Input Footer -->
    <div class="p-4 bg-gray-950 border-t border-gray-800">
        <form wire:submit.prevent="sendMessage" class="flex space-x-3">
            <input 
                type="text" 
                wire:model="userQuery" 
                placeholder="Escribe tu consulta para el agente..." 
                class="flex-1 bg-gray-900 border border-gray-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/30">
            <button 
                type="submit" 
                class="px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white font-medium rounded-xl text-sm transition-all shadow-lg shadow-cyan-500/25">
                Enviar
            </button>
        </form>
    </div>

    <!-- Slide-over Drawer for RAG Context Inspection -->
    @if($showContextDrawer)
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm z-50 flex justify-end">
            <div class="w-full max-w-md bg-gray-950 border-l border-cyan-500/40 p-6 flex flex-col h-full shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h4 class="font-bold text-cyan-400 text-sm">Contexto RAG Recuperado</h4>
                    <button wire:click="closeContextDrawer" class="text-gray-400 hover:text-white text-lg font-bold">✕</button>
                </div>
                <div class="flex-1 overflow-y-auto space-y-4">
                    @foreach($activeRagContext as $ctx)
                        <div class="bg-gray-900 border border-gray-800 rounded-xl p-4 text-xs font-mono">
                            <div class="flex justify-between text-cyan-300 font-bold mb-2">
                                <span>{{ $ctx['document_title'] ?? 'Documento' }}</span>
                                <span class="text-emerald-400">Similitud: {{ number_format(($ctx['similarity_score'] ?? 0) * 100, 1) }}%</span>
                            </div>
                            <p class="text-gray-300 leading-relaxed font-sans">{{ $ctx['snippet'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
