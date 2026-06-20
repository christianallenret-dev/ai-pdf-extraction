<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * NOTE: the model is named `CourtCase`, not `Case` — `case` is a reserved
 * word in PHP (used by switch/match), so `class Case extends Model {}`
 * would be a fatal syntax error. The underlying table is still `cases`.
 */
class CourtCase extends Model
{
    protected $table = 'cases';

    protected $fillable = [
        'case_document_id', 'case_extraction_id', 'case_number', 'case_type',
        'court_branch', 'judge', 'plaintiff', 'defendant', 'filing_date',
        'hearing_dates', 'case_summary', 'created_by',
    ];

    protected $casts = [
        'filing_date' => 'date',
        'hearing_dates' => 'array',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(CaseDocument::class, 'case_document_id');
    }

    public function extraction(): BelongsTo
    {
        return $this->belongsTo(CaseExtraction::class, 'case_extraction_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
