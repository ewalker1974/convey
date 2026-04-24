<?php

namespace App\Console\Commands;

use App\Jobs\SendBulkDocumentDeletedNotification;
use App\Models\Document;
use App\Services\StorageInterface;
use Illuminate\Console\Command;

class DeleteOldDocuments extends Command
{
    protected $signature = 'documents:delete-old';

    protected $description = 'Delete documents older than 24 hours';

    public function handle(StorageInterface $storage): int
    {
        $documents = Document::where('created_at', '<', now()->subHours(24))->get();

        $deletedFilenames = [];

        foreach ($documents as $document) {
            $deletedFilenames[] = $document->filename;
            $storage->delete($document);
            $document->delete();
        }

        if (count($deletedFilenames) > 0) {
            SendBulkDocumentDeletedNotification::dispatch($deletedFilenames);
        }

        $this->info("Deleted " . count($deletedFilenames) . " document(s) older than 24 hours.");

        return self::SUCCESS;
    }
}
