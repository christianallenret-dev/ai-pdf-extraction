<?php

namespace App\Exceptions;

/**
 * Thrown on AI API failures. Distinguish retryable cases (timeouts, 429s)
 * from terminal ones (4xx validation errors) where you call isRetryable().
 */
class AiExtractionException extends \RuntimeException
{
    public function __construct(string $message, private bool $retryable = true)
    {
        parent::__construct($message);
    }

    public function isRetryable(): bool
    {
        return $this->retryable;
    }
}
