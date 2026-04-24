<?php

namespace App\Services;

use App\Models\Document;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\StreamedResponse;

interface StorageInterface
{
    public function store(UploadedFile $file): Document;

    public function delete(Document $document): bool;

    public function download(Document $document): StreamedResponse;
}
