<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CaseExtraction extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'case_document_id', 'ai_model', 'raw_response', 'extracted_fields',
        'confidence_scores', 'overall_confidence', 'status', 'reviewed_by', 'reviewed_at',
    ];

    protected $casts = [
        'raw_response' => 'array',
        'extracted_fields' => 'array',
        'confidence_scores' => 'array',
        'overall_confidence' => 'float',
        'reviewed_at' => 'datetime',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(CaseDocument::class, 'case_document_id');
    }

    public function courtCase(): HasOne
    {
        return $this->hasOne(CourtCase::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
