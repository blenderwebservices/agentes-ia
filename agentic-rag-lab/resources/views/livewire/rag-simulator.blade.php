<div class="bg-gray-900/80 backdrop-blur-xl border border-cyan-500/30 rounded-2xl p-6 shadow-2xl text-white">
    <!-- Step Navigation Bar -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent mb-2">
            🧠 Simulador RAG Interactivo (5 Pasos)
        </h2>
        <p class="text-gray-400 text-sm">Visualiza el ciclo de vida completo de Retrieval-Augmented Generation en Laravel 13.</p>
        
        <div class="grid grid-cols-5 gap-2 mt-6">
            @foreach([
                1 => '1. Ingesta',
                2 => '2. Chunking',
                3 => '3. Embeddings',
                4 => '4. Búsqueda Vectorial',
                5 => '5. Inferencia LLM'
            ] as $stepNum => $stepLabel)
                <button 
                    wire:click="setStep({{ $stepNum }})"
                    class="py-3 px-2 text-xs font-semibold rounded-xl transition-all duration-300 border border-transparent 
                    {{ $currentStep === $stepNum 
                        ? 'bg-gradient-to-r from-cyan-500 to-blue-600 text-white border-cyan-400/50 shadow-lg shadow-cyan-500/25 scale-[1.02]' 
                        : 'bg-gray-800/60 text-gray-400 hover:bg-gray-800 hover:text-white border-gray-700/50' }}">
                    {{ $stepLabel }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Step Contents -->
    <div class="space-y-6">
        @if($currentStep === 1)
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-cyan-300">Paso 1: Ingesta de Documento / Texto Libre</h3>
                <textarea 
                    wire:model.live="inputText" 
                    rows="6" 
                    class="w-full bg-gray-950/70 border border-cyan-500/30 rounded-xl p-4 text-gray-200 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20 font-mono text-sm"
                    placeholder="Ingresa el texto a procesar..."></textarea>
                <div class="flex justify-between items-center text-xs text-gray-400">
                    <span>Caracteres: {{ strlen($inputText) }}</span>
                    <button wire:click="setStep(2)" class="px-5 py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl font-medium transition-all shadow-lg shadow-cyan-600/30">
                        Siguiente: Chunking →
                    </button>
                </div>
            </div>
        @elseif($currentStep === 2)
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-cyan-300">Paso 2: Segmentación en Chunks</h3>
                <div class="flex space-x-4 mb-4 text-sm">
                    <label class="block">
                        <span class="text-gray-400">Chunk Size (caracteres):</span>
                        <input type="number" wire:model.live="chunkSize" class="mt-1 bg-gray-950 border border-gray-700 rounded-lg p-2 text-white w-28">
                    </label>
                    <label class="block">
                        <span class="text-gray-400">Overlap (solape):</span>
                        <input type="number" wire:model.live="chunkOverlap" class="mt-1 bg-gray-950 border border-gray-700 rounded-lg p-2 text-white w-28">
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($chunks as $i => $chunk)
                        <div class="bg-gray-950/80 border border-cyan-500/20 rounded-xl p-4 relative group hover:border-cyan-400/50 transition">
                            <span class="absolute top-2 right-3 text-xs bg-cyan-950 text-cyan-300 px-2 py-0.5 rounded-full border border-cyan-500/30 font-mono">
                                Chunk #{{ $i + 1 }} ({{ $chunk['token_count'] }} tokens)
                            </span>
                            <p class="text-sm text-gray-300 mt-4 font-mono leading-relaxed">{{ $chunk['content'] }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-end">
                    <button wire:click="setStep(3)" class="px-5 py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl font-medium transition-all shadow-lg shadow-cyan-600/30">
                        Siguiente: Embeddings →
                    </button>
                </div>
            </div>
        @elseif($currentStep === 3)
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-cyan-300">Paso 3: Generación de Vector Embeddings (768 Dimensiones)</h3>
                <div class="space-y-3">
                    @foreach($embeddings as $emb)
                        <div class="bg-gray-950/80 border border-blue-500/30 rounded-xl p-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div>
                                <span class="text-xs font-mono text-cyan-400">Chunk #{{ $emb['index'] + 1 }}</span>
                                <p class="text-sm text-gray-300 italic font-mono">{{ $emb['snippet'] }}</p>
                            </div>
                            <div class="bg-gray-900 border border-gray-800 rounded-lg p-2 text-xs font-mono text-cyan-300 max-w-md overflow-x-auto">
                                [{{ implode(', ', array_map(fn($n) => number_format($n, 3), $emb['vector_preview'])) }}, ... ({{ $emb['vector_length'] }} floats)]
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-end">
                    <button wire:click="setStep(4)" class="px-5 py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl font-medium transition-all shadow-lg shadow-cyan-600/30">
                        Siguiente: Búsqueda Vectorial →
                    </button>
                </div>
            </div>
        @elseif($currentStep === 4)
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-cyan-300">Paso 4: Cosine Similarity Vector Search</h3>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Consulta de Usuario para Buscar en la Vector Store:</label>
                    <input type="text" wire:model.live="userQuery" class="w-full bg-gray-950 border border-cyan-500/40 rounded-xl p-3 text-white focus:outline-none font-mono text-sm">
                </div>

                <div class="space-y-3 mt-4">
                    @foreach($searchResults as $res)
                        <div class="bg-gray-950/90 border border-gray-800 rounded-xl p-4 flex justify-between items-center {{ $loop->first ? 'border-emerald-500/50 bg-emerald-950/10' : '' }}">
                            <div class="max-w-xl">
                                <span class="text-xs font-mono text-gray-400">Chunk #{{ $res['index'] + 1 }}</span>
                                <p class="text-sm text-gray-200 mt-1">{{ $res['content'] }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-xs text-gray-400 block">Similitud Coseno</span>
                                <span class="text-lg font-bold font-mono {{ $res['similarity'] > 0.5 ? 'text-emerald-400' : 'text-yellow-400' }}">
                                    {{ number_format($res['similarity'] * 100, 1) }}%
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-end">
                    <button wire:click="setStep(5)" class="px-5 py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl font-medium transition-all shadow-lg shadow-cyan-600/30">
                        Siguiente: Inferencia LLM →
                    </button>
                </div>
            </div>
        @elseif($currentStep === 5)
            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-cyan-300">Paso 5: Augmented Prompt & Respuesta LLM</h3>
                
                <div class="bg-gray-950 border border-cyan-500/30 rounded-xl p-4">
                    <h4 class="text-xs font-mono text-cyan-400 uppercase tracking-wider mb-2">Prompt Inyectado Consolidado:</h4>
                    <pre class="text-xs font-mono text-gray-300 whitespace-pre-wrap leading-relaxed">{{ $augmentedPrompt }}</pre>
                </div>

                <div class="bg-gradient-to-br from-cyan-950/40 to-blue-950/40 border border-cyan-400/40 rounded-xl p-5 shadow-inner">
                    <h4 class="text-xs font-mono text-emerald-400 uppercase tracking-wider mb-2">Respuesta Generada:</h4>
                    <div class="text-sm text-gray-100 whitespace-pre-line leading-relaxed font-sans">{{ $llmResponse }}</div>
                </div>
            </div>
        @endif
    </div>
</div>
