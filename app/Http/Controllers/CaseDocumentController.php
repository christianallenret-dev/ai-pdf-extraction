<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCaseDocumentRequest;
use App\Models\CaseDocument;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CaseDocumentController extends Controller
{
    /** The upload (drag-and-drop) page. */
    public function create()
    {
        $this->authorize('create', CaseDocument::class);

        return view('cases.upload');
    }

    /** List of uploaded documents — which still need manual entry vs. are completed. */
    public function index()
    {
        $documents = CaseDocument::query()
            ->with('courtCase')
            ->latest()
            ->paginate(15);

        return view('cases.queue', ['documents' => $documents]);
    }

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
            'status' => 'pending_entry',
            'uploaded_by' => $request->user()->id,
        ]);

        // No queue/job needed — there's nothing async to wait on anymore.
        return response()->json([
            'uuid' => $document->uuid,
        ], 201);
    }

    /** Data-entry screen: PDF.js viewer + blank manual-entry form. */
    public function show(string $uuid)
    {
        $document = CaseDocument::where('uuid', $uuid)->with('courtCase')->firstOrFail();
        $this->authorize('view', $document);

        // Already completed — send them to the case record instead of the entry form.
        if ($document->courtCase) {
            return redirect()->route('cases.show', $document->courtCase);
        }

        return view('cases.entry', ['document' => $document]);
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
