<?php

namespace App\DTOs;

/**
 * Wraps the raw AI API response so the rest of the app never has to
 * touch the API's response shape directly.
 */
class AiExtractionResult
{
    public function __construct(
        public readonly string $model,
        public readonly array $fields,
        public readonly array $raw,
    ) {
    }
}
