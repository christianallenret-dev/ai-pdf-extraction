<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CaseDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid', 'original_name', 'storage_path', 'mime_type',
        'file_size', 'page_count', 'is_scanned', 'status',
        'status_message', 'uploaded_by',
    ];

    protected $casts = [
        'is_scanned' => 'boolean',
    ];

    public function texts(): HasMany
    {
        return $this->hasMany(CaseDocumentText::class);
    }

    public function extractions(): HasMany
    {
        return $this->hasMany(CaseExtraction::class);
    }

    public function latestExtraction(): HasOne
    {
        return $this->hasOne(CaseExtraction::class)->latestOfMany();
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
