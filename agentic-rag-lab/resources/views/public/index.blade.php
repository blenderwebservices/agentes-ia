<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agentic RAG Lab - Plataforma de Inteligencia Artificial (Laravel 13 & Filament)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0fdfa',
                            500: '#14b8a6',
                            900: '#134e4a',
                        }
                    }
                }
            }
        }
    </script>
    @livewireStyles
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen font-sans selection:bg-cyan-500 selection:text-white">
    <div class="fixed inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-cyan-900/20 via-gray-950 to-gray-950 pointer-events-none"></div>

    <!-- Navigation Header -->
    <header class="sticky top-0 z-40 border-b border-gray-800/80 bg-gray-950/70 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center font-bold text-white shadow-lg shadow-cyan-500/30">
                    🤖
                </div>
                <div>
                    <h1 class="font-bold text-lg text-white tracking-tight">Agentic RAG Lab</h1>
                    <p class="text-xs text-cyan-400 font-mono">Laravel 13 + Filament v3/v4</p>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <a href="/admin" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white font-medium text-xs tracking-wide shadow-lg shadow-cyan-500/25 transition-all">
                    Panel Admin Filament (/admin) →
                </a>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="max-w-7xl mx-auto px-6 py-10 relative z-10" x-data="{ tab: 'simulador' }">
        <!-- Hero Title -->
        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="px-4 py-1.5 rounded-full bg-cyan-950/80 border border-cyan-500/30 text-cyan-300 text-xs font-mono font-semibold tracking-wider uppercase mb-4 inline-block">
                Monolito Acoplado en PHP & Laravel 13
            </span>
            <h2 class="text-4xl md:text-5xl font-extrabold bg-gradient-to-r from-white via-cyan-200 to-blue-400 bg-clip-text text-transparent tracking-tight leading-tight">
                Orquestación de Agentes de IA y Simulación RAG
            </h2>
            <p class="text-gray-400 mt-4 text-base leading-relaxed">
                Plataforma integrada para la ingesta de documentos, cálculo de embeddings, búsqueda por similitud de coseno y orquestación multi-agente en tiempo real.
            </p>
        </div>

        <!-- Section Tabs Switcher -->
        <div class="flex justify-center mb-8">
            <div class="bg-gray-900/90 p-1.5 rounded-2xl border border-gray-800 flex space-x-2">
                <button 
                    @click="tab = 'simulador'"
                    :class="tab === 'simulador' ? 'bg-cyan-600 text-white shadow-lg shadow-cyan-600/30' : 'text-gray-400 hover:text-white'"
                    class="px-6 py-2.5 rounded-xl text-sm font-semibold transition-all">
                    🔬 Simulador RAG 5 Pasos
                </button>
                <button 
                    @click="tab = 'multiagente'"
                    :class="tab === 'multiagente' ? 'bg-purple-600 text-white shadow-lg shadow-purple-600/30' : 'text-gray-400 hover:text-white'"
                    class="px-6 py-2.5 rounded-xl text-sm font-semibold transition-all">
                    🤖 Showcase Multi-Agente
                </button>
                <button 
                    @click="tab = 'chat'"
                    :class="tab === 'chat' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-gray-400 hover:text-white'"
                    class="px-6 py-2.5 rounded-xl text-sm font-semibold transition-all">
                    💬 Playground Conversacional
                </button>
            </div>
        </div>

        <!-- Tab Views -->
        <div x-show="tab === 'simulador'" x-cloak>
            @livewire('rag-simulator')
        </div>
        <div x-show="tab === 'multiagente'" x-cloak>
            @livewire('multi-agent-flow')
        </div>
        <div x-show="tab === 'chat'" x-cloak>
            @livewire('chat-playground')
        </div>
    </main>

    <footer class="border-t border-gray-800/60 mt-20 py-8 text-center text-xs text-gray-500 relative z-10">
        Agentic RAG Lab &copy; {{ date('Y') }} — Desarrollado sobre Laravel 13, Filament v3/v4 & Livewire.
    </footer>

    @livewireScripts
</body>
</html>
