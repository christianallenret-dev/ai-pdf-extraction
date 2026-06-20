<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCaseRequest;
use App\Models\CaseDocument;
use App\Services\Court\CaseService;

class CaseController extends Controller
{
    /** Handles the manual-entry form submit on the data-entry screen. */
    public function store(StoreCaseRequest $request, CaseDocument $document, CaseService $service)
    {
        $case = $service->store($document, $request->validated(), auth()->id());

        return redirect()->route('cases.show', $case)->with('success', 'Case saved.');
    }
}
