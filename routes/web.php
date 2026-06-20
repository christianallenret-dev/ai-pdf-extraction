<?php

use App\Http\Controllers\CaseDocumentController;
use App\Http\Controllers\CaseExtractionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::post('/case-documents', [CaseDocumentController::class, 'store'])
        ->name('case-documents.store');

    Route::get('/case-documents/{uuid}/status', [CaseDocumentController::class, 'status'])
        ->name('case-documents.status');

    Route::get('/case-documents/{uuid}/file', [CaseDocumentController::class, 'file'])
        ->name('case-documents.file');

    Route::get('/case-documents/{uuid}', [CaseDocumentController::class, 'show'])
        ->name('case-documents.show');

    Route::patch('/extractions/{extraction}', [CaseExtractionController::class, 'update'])
        ->name('extractions.update');

    Route::post('/extractions/{extraction}/accept', [CaseExtractionController::class, 'accept'])
        ->name('extractions.accept');

    Route::post('/extractions/{extraction}/reject', [CaseExtractionController::class, 'reject'])
        ->name('extractions.reject');
});
