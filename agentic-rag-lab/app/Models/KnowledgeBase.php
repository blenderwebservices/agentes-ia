<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class KnowledgeBase extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'embedding_provider',
        'chunk_size',
        'chunk_overlap',
    ];

    protected $casts = [
        'chunk_size' => 'integer',
        'chunk_overlap' => 'integer',
    ];

    public function agents(): BelongsToMany
    {
        return $this->belongsToMany(Agent::class, 'agent_knowledge_base');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function chunks(): HasManyThrough
    {
        return $this->hasManyThrough(DocumentChunk::class, Document::class);
    }
}
