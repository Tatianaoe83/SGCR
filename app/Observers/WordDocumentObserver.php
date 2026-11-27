<?php

namespace App\Observers;

use App\Models\DocumentChunk;
use App\Models\WordDocument;
use App\Services\DocumentChunkingService;
use Illuminate\Support\Facades\Log;

class WordDocumentObserver
{
    public function created(WordDocument $wordDocument): void
    {
        if (!empty($wordDocument->contenido_texto)) {
            $this->chunkDocument($wordDocument);
        }
    }

    public function updated(WordDocument $wordDocument): void
    {
        $original = $wordDocument->getOriginal();

        if (($original['contenido_texto'] ?? '') === ($wordDocument->contenido_texto ?? '')) {
            return;
        }

        if (!empty($wordDocument->contenido_texto)) {
            $this->chunkDocument($wordDocument);
        } else {
            DocumentChunk::where('word_document_id', $wordDocument->id)->delete();
        }
    }

    public function restored(WordDocument $wordDocument): void
    {
        if (!empty($wordDocument->contenido_texto)) {
            $this->chunkDocument($wordDocument);
        }
    }

    private function chunkDocument(WordDocument $wordDocument): void
    {
        try {
            app(DocumentChunkingService::class)->chunkWordDocument($wordDocument);
        } catch (\Throwable $e) {
            Log::error("Error chunkeando WordDocument {$wordDocument->id}: " . $e->getMessage());
        }
    }
}
