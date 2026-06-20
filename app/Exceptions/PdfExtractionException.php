<?php

namespace App\Exceptions;

/**
 * Thrown when pdftotext fails or the PDF can't be read at all
 * (corrupt file, password-protected, etc.) — treat as terminal, not retryable.
 */
class PdfExtractionException extends \RuntimeException
{
}
