<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCaseDocumentRequest;
use App\Jobs\ExtractCaseDataJob;
use App\Models\CaseDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CaseDocumentController extends Controller
{
    public function store(StoreCaseDocumentRequest $request)
    {
        $file = $request->file('file');
        $uuid = (string) Str::uuid();
        $path = "private/case-documents/{$uuid}.pdf";

        Storage::put($path, file_get_contents($file->getRealPath()));

        $document = CaseDocument::create([
            'uuid' => $uuid,
            'original_name' => $file->getClientOriginalName(),
            'storage_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'status' => 'uploaded',
            'uploaded_by' => $request->user()->id,
        ]);

        ExtractCaseDataJob::dispatch($document);

        return response()->json([
            'uuid' => $document->uuid,
            'status' => $document->status,
        ], 201);
    }

    /** Polling endpoint the upload page hits every couple seconds. */
    public function status(string $uuid)
    {
        $document = CaseDocument::where('uuid', $uuid)->firstOrFail();

        return response()->json([
            'status' => $document->status,
            'status_message' => $document->status_message,
        ]);
    }

    /** The review screen: PDF.js viewer + editable AI fields. */
    public function show(string $uuid)
    {
        $document = CaseDocument::where('uuid', $uuid)->with('latestExtraction')->firstOrFail();
        $this->authorize('view', $document);

        return view('cases.review', [
            'document' => $document,
            'extraction' => $document->latestExtraction,
        ]);
    }

    /** Streams the PDF bytes to PDF.js — never expose a public storage path. */
    public function file(string $uuid)
    {
        $document = CaseDocument::where('uuid', $uuid)->firstOrFail();
        $this->authorize('view', $document);

        return Storage::response($document->storage_path, $document->original_name, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
