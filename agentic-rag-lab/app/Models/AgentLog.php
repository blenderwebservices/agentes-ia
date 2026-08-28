<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgentLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'chat_session_id',
        'agent_name',
        'step_type',
        'input_payload',
        'output_payload',
        'execution_time_ms',
        'status',
    ];

    protected $casts = [
        'input_payload' => 'array',
        'output_payload' => 'array',
        'execution_time_ms' => 'integer',
    ];

    public function chatSession(): BelongsTo
    {
        return $this->belongsTo(ChatSession::class);
    }
}
