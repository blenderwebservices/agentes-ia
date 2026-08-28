<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AgentResource\Pages;
use App\Models\Agent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class AgentResource extends Resource
{
    protected static ?string $model = Agent::class;

    protected static ?string $navigationIcon = 'heroicon-o-cpu-chip';

    protected static ?string $navigationGroup = 'Gestión de IA';

    protected static ?string $modelLabel = 'Agente de IA';

    protected static ?string $pluralModelLabel = 'Agentes de IA';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Configuración del Agente')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('General')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nombre del Agente')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Forms\Set $set, $state) => $set('slug', Str::slug($state))),

                                Forms\Components\TextInput::make('slug')
                                    ->label('Slug Identificador')
                                    ->required()
                                    ->unique(Agent::class, 'slug', ignoreRecord: true),

                                Forms\Components\Textarea::make('description')
                                    ->label('Descripción Breve')
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\Toggle::make('is_active')
                                    ->label('Agente Activo')
                                    ->default(true),
                            ])->columns(2),

                        Forms\Components\Tabs\Tab::make('Parámetros LLM')
                            ->schema([
                                Forms\Components\Select::make('llm_provider')
                                    ->label('Proveedor de LLM')
                                    ->options([
                                        'gemini' => 'Google Gemini API',
                                        'openai' => 'OpenAI API',
                                        'anthropic' => 'Anthropic Claude',
                                        'ollama' => 'Ollama (Local)',
                                    ])
                                    ->default('gemini')
                                    ->required(),

                                Forms\Components\TextInput::make('model_name')
                                    ->label('Nombre del Modelo')
                                    ->default('gemini-1.5-flash')
                                    ->required(),

                                Forms\Components\TextInput::make('temperature')
                                    ->label('Temperatura (Creatividad)')
                                    ->numeric()
                                    ->minValue(0.0)
                                    ->maxValue(1.0)
                                    ->step(0.1)
                                    ->default(0.7),

                                Forms\Components\TextInput::make('top_p')
                                    ->label('Top P')
                                    ->numeric()
                                    ->minValue(0.0)
                                    ->maxValue(1.0)
                                    ->step(0.05)
                                    ->default(0.9),

                                Forms\Components\Textarea::make('system_prompt')
                                    ->label('System Prompt (Instrucción Base)')
                                    ->rows(6)
                                    ->required()
                                    ->columnSpanFull(),
                            ])->columns(2),

                        Forms\Components\Tabs\Tab::make('Bases de Conocimiento (RAG)')
                            ->schema([
                                Forms\Components\Select::make('knowledgeBases')
                                    ->label('Asociar Bases de Conocimiento')
                                    ->relationship('knowledgeBases', 'name')
                                    ->multiple()
                                    ->preload()
                                    ->columnSpanFull(),
                            ]),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('llm_provider')
                    ->label('Proveedor')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'gemini' => 'info',
                        'openai' => 'success',
                        'anthropic' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('model_name')
                    ->label('Modelo')
                    ->sortable(),

                Tables\Columns\TextColumn::make('temperature')
                    ->label('Temp')
                    ->numeric(1),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Estado')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Estado'),
                Tables\Filters\SelectFilter::make('llm_provider')
                    ->options([
                        'gemini' => 'Gemini',
                        'openai' => 'OpenAI',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAgents::route('/'),
            'create' => Pages\CreateAgent::route('/create'),
            'edit' => Pages\EditAgent::route('/{record}/edit'),
        ];
    }
}
