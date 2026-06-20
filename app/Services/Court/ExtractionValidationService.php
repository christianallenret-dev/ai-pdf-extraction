<?php

namespace App\Services\Court;

use App\DTOs\AiExtractionResult;
use App\DTOs\ValidatedExtraction;

class ExtractionValidationService
{
    private array $allowedCaseTypes = ['civil', 'criminal', 'special_proceeding', 'other'];

    /** Fields worth blending confidence for and showing review badges on. */
    private array $confidenceFields = [
        'case_number', 'case_type', 'judge', 'court_branch', 'plaintiff', 'defendant', 'filing_date',
    ];

    public function validate(AiExtractionResult $result, string $sourceText): ValidatedExtraction
    {
        $fields = $result->fields;
        $modelConfidence = $fields['confidence'] ?? [];
        unset($fields['confidence']);

        if (!empty($fields['case_type']) && !in_array($fields['case_type'], $this->allowedCaseTypes, true)) {
            $fields['case_type'] = 'other';
        }

        if (!empty($fields['filing_date']) && !$this->isValidDate($fields['filing_date'])) {
            $fields['filing_date'] = null;
        }

        $fields['hearing_dates'] = array_values(array_filter(
            $fields['hearing_dates'] ?? [],
            fn ($date) => $this->isValidDate($date),
        ));

        $confidenceScores = [];
        foreach ($this->confidenceFields as $field) {
            $modelScore = $modelConfidence[$field] ?? 0.5;
            $matchScore = $this->textMatchScore($fields[$field] ?? null, $sourceText);

            // Blend the model's self-reported confidence with a deterministic
            // verbatim-match check against the source text — this is what
            // catches hallucinated values the model is otherwise "confident" about.
            $confidenceScores[$field] = round((0.5 * $modelScore) + (0.5 * $matchScore), 3);
        }

        $overallConfidence = count($confidenceScores)
            ? round(array_sum($confidenceScores) / count($confidenceScores), 3)
            : 0.0;

        return new ValidatedExtraction(
            fields: $fields,
            confidenceScores: $confidenceScores,
            overallConfidence: $overallConfidence,
        );
    }

    private function isValidDate(?string $date): bool
    {
        if (!$date) {
            return false;
        }

        $parsed = \DateTime::createFromFormat('Y-m-d', $date);

        return $parsed && $parsed->format('Y-m-d') === $date;
    }

    private function textMatchScore(?string $value, string $sourceText): float
    {
        if (!$value) {
            return 0.0;
        }

        // Cheap verbatim check — good enough signal without pulling in a
        // fuzzy-matching library. Swap for Levenshtein-ratio if you need
        // tolerance for OCR noise later.
        return str_contains($sourceText, $value) ? 1.0 : 0.3;
    }
}
