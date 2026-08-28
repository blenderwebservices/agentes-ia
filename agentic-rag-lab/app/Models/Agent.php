<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'system_prompt',
        'llm_provider',
        'model_name',
        'temperature',
        'top_p',
        'is_active',
        'tools_config',
    ];

    protected $casts = [
        'temperature' => 'float',
        'top_p' => 'float',
        'is_active' => 'boolean',
        'tools_config' => 'array',
    ];

    public function knowledgeBases(): BelongsToMany
    {
        return $this->belongsToMany(KnowledgeBase::class, 'agent_knowledge_base');
    }

    public function chatSessions(): HasMany
    {
        return $this->hasMany(ChatSession::class);
    }
}
