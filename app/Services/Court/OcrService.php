<?php

namespace App\Services\Court;

use App\Exceptions\OcrFailedException;
use Illuminate\Support\Str;
use Spatie\PdfToImage\Pdf as PdfToImage;
use thiagoalessio\TesseractOCR\TesseractOCR;

class OcrService
{
    /**
     * Rasterizes each page to a 300 DPI PNG, runs Tesseract on it,
     * concatenates the per-page text, and cleans up the temp images.
     *
     * Requires: Imagick + Ghostscript installed, and the `tesseract`
     * binary on PATH. See Section 2A of the implementation plan.
     */
    public function extract(string $absolutePath): string
    {
        $tmpDir = storage_path('app/tmp');
        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0755, true);
        }

        try {
            $pdf = new PdfToImage($absolutePath);
            $pageCount = $pdf->getNumberOfPages();
            $text = '';

            for ($page = 1; $page <= $pageCount; $page++) {
                $imagePath = $tmpDir . '/' . Str::uuid() . '.png';

                $pdf->setPage($page)
                    ->setResolution(300)
                    ->saveImage($imagePath);

                $text .= (new TesseractOCR($imagePath))
                    ->lang('eng')
                    ->psm(1) // automatic page segmentation — good for mixed headers/stamps/body
                    ->run();

                $text .= "\n\n";

                @unlink($imagePath);
            }

            return trim($text);
        } catch (\Throwable $e) {
            throw new OcrFailedException("OCR failed: {$e->getMessage()}", previous: $e);
        }
    }
}
