<?php

namespace App\DTOs;

class ValidatedExtraction
{
    public function __construct(
        public readonly array $fields,
        public readonly array $confidenceScores,
        public readonly float $overallConfidence,
    ) {
    }
}
