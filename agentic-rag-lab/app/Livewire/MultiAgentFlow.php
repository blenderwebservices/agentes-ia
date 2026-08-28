<?php

namespace App\Livewire;

use Livewire\Component;

class MultiAgentFlow extends Component
{
    public string $userTopic = "Arquitectura de Agentes con RAG en Laravel 13";
    public bool $isRunning = false;
    public int $currentStep = 0;

    public array $agents = [
        [
            'id' => 1,
            'role' => 'Orquestador Principal',
            'name' => 'Agent Master',
            'status' => 'idle', // idle, active, completed
            'action' => 'Analizando la intención del usuario y planificando el pipeline.',
            'output' => null,
            'time' => 0,
        ],
        [
            'id' => 2,
            'role' => 'Buscador RAG (Retriever)',
            'name' => 'Search Agent',
            'status' => 'idle',
            'action' => 'Ejecutando búsqueda vectorial por similitud coseno en la Base de Conocimiento.',
            'output' => null,
            'time' => 0,
        ],
        [
            'id' => 3,
            'role' => 'Redactor Técnico (Writer)',
            'name' => 'Synthesis Agent',
            'status' => 'idle',
            'action' => 'Sintetizando información y redactando la respuesta final.',
            'output' => null,
            'time' => 0,
        ],
    ];

    public function runFlow()
    {
        $this->isRunning = true;
        $this->currentStep = 1;

        // Step 1: Orchestrator
        $this->agents[0]['status'] = 'completed';
        $this->agents[0]['output'] = "Intención identificada: Consulta técnica. Tarea delegada a Search Agent.";
        $this->agents[0]['time'] = 145;

        // Step 2: Retriever
        $this->agents[1]['status'] = 'completed';
        $this->agents[1]['output'] = "3 Chunks recuperados (Similitud: 94.2%). Relevancia de contexto alta.";
        $this->agents[1]['time'] = 312;

        // Step 3: Writer
        $this->agents[2]['status'] = 'completed';
        $this->agents[2]['output'] = "Respuesta técnica estructurada generada en 420 tokens.";
        $this->agents[2]['time'] = 580;

        $this->currentStep = 3;
        $this->isRunning = false;
    }

    public function resetFlow()
    {
        foreach ($this->agents as &$agent) {
            $agent['status'] = 'idle';
            $agent['output'] = null;
            $agent['time'] = 0;
        }
        $this->currentStep = 0;
        $this->isRunning = false;
    }

    public function render()
    {
        return view('livewire.multi-agent-flow');
    }
}
