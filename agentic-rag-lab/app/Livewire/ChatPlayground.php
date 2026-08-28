<?php

namespace App\Livewire;

use App\Models\Agent;
use App\Models\ChatSession;
use App\Services\RAG\RAGPipelineService;
use Livewire\Component;

class ChatPlayground extends Component
{
    public ?int $selectedAgentId = null;
    public ?int $currentSessionId = null;

    public string $userQuery = "";
    public array $messages = [];
    public bool $showContextDrawer = false;
    public array $activeRagContext = [];
    public bool $isSending = false;

    public function mount()
    {
        $defaultAgent = Agent::where('is_active', true)->first();
        if ($defaultAgent) {
            $this->selectedAgentId = $defaultAgent->id;
            $this->initSession();
        }
    }

    public function updatedSelectedAgentId()
    {
        $this->initSession();
    }

    public function initSession()
    {
        if (!$this->selectedAgentId) return;

        $agent = Agent::find($this->selectedAgentId);
        if (!$agent) return;

        $session = ChatSession::create([
            'agent_id' => $agent->id,
            'title' => "Sesión con {$agent->name} - " . now()->format('H:i'),
        ]);

        $this->currentSessionId = $session->id;
        $this->loadMessages();
    }

    public function loadMessages()
    {
        if (!$this->currentSessionId) {
            $this->messages = [];
            return;
        }

        $session = ChatSession::with('messages')->find($this->currentSessionId);
        $this->messages = $session?->messages->toArray() ?? [];
    }

    public function sendMessage()
    {
        $query = trim($this->userQuery);
        if (empty($query) || !$this->selectedAgentId || !$this->currentSessionId) {
            return;
        }

        $this->userQuery = "";
        $this->isSending = true;

        $agent = Agent::find($this->selectedAgentId);
        $session = ChatSession::find($this->currentSessionId);

        /** @var RAGPipelineService $ragPipeline */
        $ragPipeline = app(RAGPipelineService::class);
        $ragPipeline->runPipeline($agent, $session, $query);

        $this->loadMessages();
        $this->isSending = false;
    }

    public function openContextDrawer(array $ragContext)
    {
        $this->activeRagContext = $ragContext;
        $this->showContextDrawer = true;
    }

    public function closeContextDrawer()
    {
        $this->showContextDrawer = false;
        $this->activeRagContext = [];
    }

    public function render()
    {
        return view('livewire.chat-playground', [
            'agents' => Agent::where('is_active', true)->get(),
        ]);
    }
}
