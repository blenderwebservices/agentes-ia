<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KnowledgeBaseResource\Pages;
use App\Models\KnowledgeBase;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KnowledgeBaseResource extends Resource
{
    protected static ?string $model = KnowledgeBase::class;

    protected static ?string $navigationIcon = 'heroicon-o-server-stack';

    protected static ?string $navigationGroup = 'Gestión RAG';

    protected static ?string $modelLabel = 'Base de Conocimiento';

    protected static ?string $pluralModelLabel = 'Bases de Conocimiento';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información de la Base de Conocimiento')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nombre de la Base de Conocimiento')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Textarea::make('description')
                            ->label('Descripción')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Select::make('embedding_provider')
                            ->label('Modelo de Embedding')
                            ->options([
                                'gemini-text-embedding-004' => 'Google Gemini (text-embedding-004)',
                                'openai-text-embedding-3-small' => 'OpenAI (text-embedding-3-small)',
                            ])
                            ->default('gemini-text-embedding-004')
                            ->required(),

                        Forms\Components\TextInput::make('chunk_size')
                            ->label('Tamaño de Chunk (caracteres)')
                            ->numeric()
                            ->default(500)
                            ->required(),

                        Forms\Components\TextInput::make('chunk_overlap')
                            ->label('Solapamiento de Chunk (overlap)')
                            ->numeric()
                            ->default(50)
                            ->required(),
                    ])->columns(2),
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

                Tables\Columns\TextColumn::make('documents_count')
                    ->label('Documentos')
                    ->counts('documents')
                    ->badge(),

                Tables\Columns\TextColumn::make('embedding_provider')
                    ->label('Embedding Provider')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('chunk_size')
                    ->label('Chunk Size'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKnowledgeBases::route('/'),
            'create' => Pages\CreateKnowledgeBase::route('/create'),
            'edit' => Pages\EditKnowledgeBase::route('/{record}/edit'),
        ];
    }
}
