<?php

// Paste these into routes/web.php (inside your existing auth-protected group).

use App\Http\Controllers\CaseController;
use App\Http\Controllers\CaseDocumentController;
use App\Http\Controllers\CourtCaseController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Upload pipeline — order matters: literal paths before the {uuid} wildcard
    Route::get('/case-documents', [CaseDocumentController::class, 'index'])
        ->name('case-documents.index');

    Route::get('/case-documents/create', [CaseDocumentController::class, 'create'])
        ->name('case-documents.create');

    Route::post('/case-documents', [CaseDocumentController::class, 'store'])
        ->name('case-documents.store');

    Route::get('/case-documents/{uuid}/file', [CaseDocumentController::class, 'file'])
        ->name('case-documents.file');

    Route::get('/case-documents/{uuid}', [CaseDocumentController::class, 'show'])
        ->name('case-documents.show');

    // Manual case entry — submits the form on the data-entry screen
    Route::post('/case-documents/{document:uuid}/case', [CaseController::class, 'store'])
        ->name('cases.store');

    // Saved cases
    Route::get('/cases', [CourtCaseController::class, 'index'])
        ->name('cases.index');

    Route::get('/cases/{case}', [CourtCaseController::class, 'show'])
        ->name('cases.show');
});
