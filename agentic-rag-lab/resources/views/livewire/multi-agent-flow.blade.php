<div class="bg-gray-900/80 backdrop-blur-xl border border-purple-500/30 rounded-2xl p-6 shadow-2xl text-white">
    <div class="mb-6 flex justify-between items-center flex-wrap gap-4">
        <div>
            <h2 class="text-2xl font-bold bg-gradient-to-r from-purple-400 via-pink-400 to-cyan-400 bg-clip-text text-transparent">
                🤖 Showcase Multi-Agente en Tiempo Real
            </h2>
            <p class="text-gray-400 text-sm">Observa la delegación de tareas entre el Orquestador, Buscador y Redactor.</p>
        </div>
        <div class="flex space-x-3">
            <button 
                wire:click="runFlow" 
                class="px-5 py-2.5 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 text-white font-medium rounded-xl shadow-lg shadow-purple-500/25 transition-all">
                ▶ Simular Ejecución Pipeline
            </button>
            <button 
                wire:click="resetFlow" 
                class="px-4 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-xl transition font-medium border border-gray-700">
                Reiniciar
            </button>
        </div>
    </div>

    <!-- Agent Workflow Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative">
        @foreach($agents as $agent)
            <div class="bg-gray-950/80 border {{ $agent['status'] === 'completed' ? 'border-purple-500/60 shadow-lg shadow-purple-500/10' : 'border-gray-800' }} rounded-2xl p-5 relative overflow-hidden transition-all duration-300">
                @if($agent['status'] === 'completed')
                    <div class="absolute top-0 right-0 bg-emerald-500 text-gray-950 text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-bl-xl">
                        Done ({{ $agent['time'] }} ms)
                    </div>
                @else
                    <div class="absolute top-0 right-0 bg-gray-800 text-gray-400 text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-bl-xl">
                        Standby
                    </div>
                @endif

                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-950/80 border border-purple-500/40 flex items-center justify-center text-purple-300 font-bold">
                        A{{ $agent['id'] }}
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-gray-200">{{ $agent['name'] }}</h4>
                        <span class="text-xs text-purple-400 block">{{ $agent['role'] }}</span>
                    </div>
                </div>

                <p class="text-xs text-gray-400 leading-relaxed mb-4 min-h-[36px]">
                    {{ $agent['action'] }}
                </p>

                @if($agent['output'])
                    <div class="bg-gray-900 border border-purple-500/20 rounded-xl p-3 text-xs font-mono text-purple-200">
                        <span class="text-[10px] text-gray-400 block mb-1">Output:</span>
                        {{ $agent['output'] }}
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
