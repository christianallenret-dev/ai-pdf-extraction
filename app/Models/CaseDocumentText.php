<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseDocumentText extends Model
{
    public $timestamps = false;

    protected $fillable = ['case_document_id', 'raw_text', 'extraction_method'];

    public function document(): BelongsTo
    {
        return $this->belongsTo(CaseDocument::class, 'case_document_id');
    }
}
