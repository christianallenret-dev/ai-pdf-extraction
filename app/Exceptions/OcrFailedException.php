<?php

namespace App\Exceptions;

/**
 * Thrown when rasterizing pages or running Tesseract fails.
 */
class OcrFailedException extends \RuntimeException
{
}
