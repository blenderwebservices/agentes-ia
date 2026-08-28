<?php

namespace App\Filament\Widgets;

use App\Models\AgentLog;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class AgentExecutionLogWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Últimos Logs de Ejecución Multi-Agente';

    public function table(Table $table): Table
    {
        return $table
            ->query(AgentLog::query()->latest()->limit(10))
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Hora')
                    ->dateTime('H:i:s'),

                Tables\Columns\TextColumn::make('agent_name')
                    ->label('Agente')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('step_type')
                    ->label('Paso / Acción')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'SEARCH_RETRIEVAL' => 'info',
                        'WRITER_INFERENCE' => 'success',
                        'ORCHESTRATION' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('execution_time_ms')
                    ->label('Duración')
                    ->formatStateUsing(fn ($state) => "{$state} ms")
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'success' => 'success',
                        'warning' => 'warning',
                        'error' => 'danger',
                        default => 'gray',
                    }),
            ]);
    }
}
