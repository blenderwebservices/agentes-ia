<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DocumentResource\Pages;
use App\Jobs\ProcessDocumentChunkingJob;
use App\Models\Document;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Gestión RAG';

    protected static ?string $modelLabel = 'Documento';

    protected static ?string $pluralModelLabel = 'Documentos';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detalles del Documento')
                    ->schema([
                        Forms\Components\Select::make('knowledge_base_id')
                            ->label('Base de Conocimiento')
                            ->relationship('knowledgeBase', 'name')
                            ->required(),

                        Forms\Components\TextInput::make('title')
                            ->label('Título del Documento')
                            ->required(),

                        Forms\Components\FileUpload::make('file_path')
                            ->label('Archivo Documento (PDF, TXT, MD)')
                            ->disk('public')
                            ->directory('documents')
                            ->acceptedFileTypes(['application/pdf', 'text/plain', 'text/markdown', 'text/x-markdown'])
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('knowledgeBase.name')
                    ->label('Base de Conocimiento')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'indexed' => 'success',
                        'processing' => 'warning',
                        'failed' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('total_chunks')
                    ->label('Chunks')
                    ->sortable(),

                Tables\Columns\TextColumn::make('token_count')
                    ->label('Tokens')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Fecha Carga')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->actions([
                Tables\Actions\Action::make('reindex')
                    ->label('Re-indexar')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->action(function (Document $record) {
                        dispatch(new ProcessDocumentChunkingJob($record));
                        Notification::make()
                            ->title('Procesamiento iniciado')
                            ->body("El documento {$record->title} ha sido encolado para re-indexar.")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDocuments::route('/'),
            'create' => Pages\CreateDocument::route('/create'),
            'edit' => Pages\EditDocument::route('/{record}/edit'),
        ];
    }
}
