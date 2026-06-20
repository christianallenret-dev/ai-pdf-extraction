<?php

namespace App\Services\Court;

use App\DTOs\AiExtractionResult;
use App\Exceptions\AiExtractionException;
use Illuminate\Support\Facades\Http;

class AiExtractionService
{
    /**
     * Tool/function-calling schema. Forcing the model into this shape is
     * far more reliable than asking for "JSON only" in plain prose.
     */
    private function schema(): array
    {
        return [
            'name' => 'extract_case_data',
            'description' => 'Extract structured court case data from raw document text.',
            'input_schema' => [
                'type' => 'object',
                'properties' => [
                    'case_number'   => ['type' => ['string', 'null']],
                    'case_type'     => ['type' => ['string', 'null']],
                    'court_branch'  => ['type' => ['string', 'null']],
                    'judge'         => ['type' => ['string', 'null']],
                    'plaintiff'     => ['type' => ['string', 'null']],
                    'defendant'     => ['type' => ['string', 'null']],
                    'filing_date'   => ['type' => ['string', 'null']],
                    'hearing_dates' => ['type' => 'array', 'items' => ['type' => 'string']],
                    'case_summary'  => ['type' => ['string', 'null']],
                    'confidence'    => ['type' => 'object'],
                ],
                'required' => ['case_number', 'case_type'],
            ],
        ];
    }

    public function extract(string $text): AiExtractionResult
    {
        $response = Http::withHeaders([
            'x-api-key' => config('services.anthropic.key'),
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->timeout(60)->post('https://api.anthropic.com/v1/messages', [
            'model' => 'claude-sonnet-4-6',
            'max_tokens' => 1024,
            'temperature' => 0, // deterministic extraction, not creative work
            'tools' => [$this->schema()],
            'tool_choice' => ['type' => 'tool', 'name' => 'extract_case_data'],
            'system' => 'You are a legal document data-extraction assistant. Extract ONLY '
                . 'what is explicitly stated in the text below. If a field is not present, '
                . 'set it to null — never guess or infer a value that is not stated.',
            'messages' => [
                ['role' => 'user', 'content' => $text],
            ],
        ]);

        if ($response->failed()) {
            $retryable = $response->status() === 429 || $response->serverError();

            throw new AiExtractionException(
                "AI API request failed: {$response->status()} {$response->body()}",
                retryable: $retryable,
            );
        }

        $body = $response->json();
        $toolUse = collect($body['content'] ?? [])->firstWhere('type', 'tool_use');

        if (!$toolUse) {
            throw new AiExtractionException('AI response did not contain structured output.', retryable: false);
        }

        return new AiExtractionResult(
            model: $body['model'] ?? 'unknown',
            fields: $toolUse['input'],
            raw: $body,
        );
    }
}
