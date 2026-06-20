<?php

namespace App\Services\Court;

use App\Models\AuditLog;
use App\Models\CaseExtraction;
use App\Models\CourtCase;
use Illuminate\Support\Facades\DB;

class CaseAcceptanceService
{
    /**
     * Copies the (human-reviewed) extracted fields into the permanent
     * `cases` table. Wrapped in a transaction — never write a half-saved case.
     */
    public function accept(CaseExtraction $extraction, array $finalFields, int $userId): CourtCase
    {
        return DB::transaction(function () use ($extraction, $finalFields, $userId) {
            $case = CourtCase::create([
                'case_document_id'   => $extraction->case_document_id,
                'case_extraction_id' => $extraction->id,
                'case_number'        => $finalFields['case_number'],
                'case_type'          => $finalFields['case_type'],
                'court_branch'       => $finalFields['court_branch'] ?? null,
                'judge'              => $finalFields['judge'] ?? null,
                'plaintiff'          => $finalFields['plaintiff'] ?? null,
                'defendant'          => $finalFields['defendant'] ?? null,
                'filing_date'        => $finalFields['filing_date'] ?? null,
                'hearing_dates'      => $finalFields['hearing_dates'] ?? [],
                'case_summary'       => $finalFields['case_summary'] ?? null,
                'created_by'         => $userId,
            ]);

            $extraction->update([
                'status' => 'accepted',
                'reviewed_by' => $userId,
                'reviewed_at' => now(),
            ]);

            AuditLog::record('accepted', $case, before: null, after: $finalFields);

            return $case;
        });
    }

    public function reject(CaseExtraction $extraction, int $userId): void
    {
        $extraction->update([
            'status' => 'rejected',
            'reviewed_by' => $userId,
            'reviewed_at' => now(),
        ]);

        AuditLog::record('rejected', $extraction);
    }
}
