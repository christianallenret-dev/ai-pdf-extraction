<?php

namespace App\Jobs;

use App\Exceptions\AiExtractionException;
use App\Models\CaseDocument;
use App\Models\CaseDocumentText;
use App\Models\CaseExtraction;
use App\Services\Court\AiExtractionService;
use App\Services\Court\ExtractionValidationService;
use App\Services\Court\OcrService;
use App\Services\Court\PdfTextExtractionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ExtractCaseDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public function __construct(public CaseDocument $caseDocument)
    {
    }

    /** Only worth retrying transient AI failures — 30s gives a rate limit window time to clear. */
    public function backoff(): array
    {
        return [30];
    }

    public function handle(
        PdfTextExtractionService $textService,
        OcrService $ocrService,
        AiExtractionService $aiService,
        ExtractionValidationService $validator,
    ): void {
        $document = $this->caseDocument;
        $absolutePath = storage_path('app/' . $document->storage_path);

        $document->update(['status' => 'extracting_text']);
        $pageCount = $textService->getPageCount($absolutePath);
        $text = $textService->extract($absolutePath);

        $isScanned = $textService->isLikelyScanned($text, $pageCount);

        if ($isScanned) {
            $document->update(['status' => 'ocr_processing', 'is_scanned' => true]);
            $text = $ocrService->extract($absolutePath);
        }

        $document->update(['page_count' => $pageCount]);

        CaseDocumentText::create([
            'case_document_id' => $document->id,
            'raw_text' => $text,
            'extraction_method' => $isScanned ? 'ocr' : 'pdf_text',
        ]);

        $document->update(['status' => 'ai_processing']);

        try {
            $aiResult = $aiService->extract($text);
        } catch (AiExtractionException $e) {
            if (!$e->isRetryable()) {
                $this->fail($e); // skip the retry entirely for terminal AI failures
                return;
            }
            throw $e; // let the queue's retry/backoff handle transient ones
        }

        $validated = $validator->validate($aiResult, $text);

        CaseExtraction::create([
            'case_document_id' => $document->id,
            'ai_model' => $aiResult->model,
            'raw_response' => $aiResult->raw,
            'extracted_fields' => $validated->fields,
            'confidence_scores' => $validated->confidenceScores,
            'overall_confidence' => $validated->overallConfidence,
        ]);

        $document->update(['status' => 'ready_for_review']);
    }

    public function failed(\Throwable $exception): void
    {
        $this->caseDocument->update([
            'status' => 'failed',
            'status_message' => $exception->getMessage(),
        ]);

        Log::error('Case extraction failed', [
            'document_id' => $this->caseDocument->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
