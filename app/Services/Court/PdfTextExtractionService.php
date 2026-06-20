<?php

namespace App\Services\Court;

use App\Exceptions\PdfExtractionException;
use Spatie\PdfToText\Pdf;

class PdfTextExtractionService
{
    /**
     * Extract the embedded text layer of a PDF using poppler's pdftotext.
     * Throws if pdftotext itself fails (corrupt/encrypted file etc.) —
     * this is treated as a terminal failure, not retried.
     */
    public function extract(string $absolutePath): string
    {
        try {
            $binary = config('services.poppler.binary_path'); // null is fine if pdftotext is on PATH

            return $binary
                ? Pdf::getText($absolutePath, $binary)
                : Pdf::getText($absolutePath);
        } catch (\Throwable $e) {
            throw new PdfExtractionException(
                "Failed to extract text from PDF: {$e->getMessage()}",
                previous: $e,
            );
        }
    }

    /**
     * Uses pdfinfo (ships alongside pdftotext in poppler-utils) to get
     * the page count without needing a separate PHP library.
     */
    public function getPageCount(string $absolutePath): int
    {
        $output = shell_exec('pdfinfo ' . escapeshellarg($absolutePath) . ' 2>/dev/null');

        if ($output && preg_match('/Pages:\s+(\d+)/', $output, $matches)) {
            return (int) $matches[1];
        }

        return 1;
    }

    /**
     * Heuristic: court PDFs with a real text layer have far more than
     * 20 characters per page. Anything below that is almost certainly
     * a scanned image with no extractable text — route to OCR.
     */
    public function isLikelyScanned(string $text, int $pageCount): bool
    {
        $avgCharsPerPage = mb_strlen(trim($text)) / max($pageCount, 1);

        return $avgCharsPerPage < 20;
    }
}
