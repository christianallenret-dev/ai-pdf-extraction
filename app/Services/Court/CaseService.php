<?php

namespace App\Services\Court;

use App\Models\AuditLog;
use App\Models\CaseDocument;
use App\Models\CourtCase;
use Illuminate\Support\Facades\DB;

class CaseService
{
    /**
     * Creates the case record from manually entered fields, marks the
     * source document completed, and writes an audit entry. Wrapped in
     * a transaction — never leave a half-saved case.
     */
    public function store(CaseDocument $document, array $fields, int $userId): CourtCase
    {
        return DB::transaction(function () use ($document, $fields, $userId) {
            $case = CourtCase::create([
                'case_document_id' => $document->id,
                'case_number'      => $fields['case_number'],
                'case_type'        => $fields['case_type'],
                'court_branch'     => $fields['court_branch'] ?? null,
                'judge'            => $fields['judge'] ?? null,
                'plaintiff'        => $fields['plaintiff'] ?? null,
                'defendant'        => $fields['defendant'] ?? null,
                'filing_date'      => $fields['filing_date'] ?? null,
                'hearing_dates'    => array_values(array_filter($fields['hearing_dates'] ?? [])),
                'case_summary'     => $fields['case_summary'] ?? null,
                'created_by'       => $userId,
            ]);

            $document->update(['status' => 'completed']);

            AuditLog::record('case_created', $case, before: null, after: $fields);

            return $case;
        });
    }
}
