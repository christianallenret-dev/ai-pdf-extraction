<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CaseDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid', 'original_name', 'storage_path', 'mime_type',
        'file_size', 'status', 'uploaded_by',
    ];

    public function courtCase(): HasOne
    {
        return $this->hasOne(CourtCase::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
