<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Jobs\SendDocumentDeletedNotification;
use App\Services\StorageInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Inertia\Inertia;
use Inertia\Response;

class DocumentController extends Controller
{
    public function __construct(
        private readonly StorageInterface $storage,
    ) {}

    public function index(): Response
    {
        return Inertia::render('Documents', [
            'documents' => Document::paginate(10),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|max:10240|mimes:pdf,docx',
        ]);

        $file = $request->file('file');
        $document = $this->storage->store($file);

        return response()->json($document, 201);
    }

    public function download(Document $document): StreamedResponse
    {
        return $this->storage->download($document);
    }

    public function destroy(Document $document): RedirectResponse
    {
        $filename = $document->filename;

        $this->storage->delete($document);
        $document->delete();

        SendDocumentDeletedNotification::dispatch($filename);

        return redirect()->back();
    }
}
