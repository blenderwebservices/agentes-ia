<?php

namespace App\Filament\Widgets;

use App\Models\Agent;
use App\Models\ChatMessage;
use App\Models\Document;
use App\Models\KnowledgeBase;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TokenUsageStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalTokens = ChatMessage::sum('tokens_used');
        $avgLatency = ChatMessage::avg('latency_ms') ?? 0;
        $totalAgents = Agent::where('is_active', true)->count();
        $totalDocuments = Document::where('status', 'indexed')->count();

        return [
            Stat::make('Tokens Consumidos', number_format($totalTokens))
                ->description('Tokens procesados por la plataforma')
                ->descriptionIcon('heroicon-m-bolt')
                ->color('success'),

            Stat::make('Latencia Promedio', number_format($avgLatency, 0) . ' ms')
                ->description('Tiempo promedio de inferencia LLM')
                ->descriptionIcon('heroicon-m-clock')
                ->color('info'),

            Stat::make('Agentes Activos', $totalAgents)
                ->description('Agentes de IA en producción')
                ->descriptionIcon('heroicon-m-cpu-chip')
                ->color('primary'),

            Stat::make('Documentos Indexados', $totalDocuments)
                ->description('Documentos vectorizados en RAG')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('warning'),
        ];
    }
}
