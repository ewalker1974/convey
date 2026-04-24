<?php

namespace App\Services;

use App\Models\Document;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class S3Storage implements StorageInterface
{
    public function store(UploadedFile $file): Document
    {
        $path = $file->store('documents', 's3');
        $url = Storage::disk('s3')->url($path);

        return Document::create([
            'filename' => $file->getClientOriginalName(),
            'url' => $url,
        ]);
    }

    public function delete(Document $document): bool
    {
        $path = $this->extractPath($document);

        return Storage::disk('s3')->delete($path);
    }

    public function download(Document $document): StreamedResponse
    {
        $path = $this->extractPath($document);

        return Storage::disk('s3')->download($path, $document->filename);
    }

    private function extractPath(Document $document): string
    {
        $path = parse_url($document->url, PHP_URL_PATH);

        return preg_replace('#^/?[^/]+/#', '', $path);
    }
}
