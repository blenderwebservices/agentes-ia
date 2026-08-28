<?php

namespace App\Filament\Resources\DocumentResource\Pages;

use App\Filament\Resources\DocumentResource;
use App\Jobs\ProcessDocumentChunkingJob;
use Filament\Resources\Pages\CreateRecord;

class CreateDocument extends CreateRecord
{
    protected static string $resource = DocumentResource::class;

    protected function afterCreate(): void
    {
        /** @var \App\Models\Document $record */
        $record = $this->record;
        dispatch(new ProcessDocumentChunkingJob($record));
    }
}
