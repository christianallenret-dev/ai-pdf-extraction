<?php

namespace App\Http\Controllers;

use App\Models\CourtCase;

class CourtCaseController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', CourtCase::class);

        $cases = CourtCase::query()->latest()->paginate(15);

        return view('cases.index', ['cases' => $cases]);
    }

    public function show(CourtCase $case)
    {
        $this->authorize('view', $case);

        $case->load('document', 'creator');

        return view('cases.show', ['case' => $case]);
    }
}
