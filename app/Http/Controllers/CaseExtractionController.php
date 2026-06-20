<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCaseExtractionRequest;
use App\Models\CaseExtraction;
use App\Services\Court\CaseAcceptanceService;

class CaseExtractionController extends Controller
{
    /** Autosave endpoint hit on every field edit (draft, before acceptance). */
    public function update(UpdateCaseExtractionRequest $request, CaseExtraction $extraction)
    {
        $extraction->update([
            'extracted_fields' => array_merge($extraction->extracted_fields ?? [], $request->validated()),
        ]);

        return response()->json(['status' => 'draft_saved']);
    }

    public function accept(CaseExtraction $extraction, CaseAcceptanceService $service)
    {
        $this->authorize('update', $extraction);

        $case = $service->accept($extraction, $extraction->extracted_fields, auth()->id());

        return redirect()->route('cases.upload', $case)->with('success', 'Case accepted.');
    }

    public function reject(CaseExtraction $extraction, CaseAcceptanceService $service)
    {
        $this->authorize('update', $extraction);

        $service->reject($extraction, auth()->id());

        return redirect()->route('cases.upload')->with('success', 'Document rejected.');
    }
}
