<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'action', 'auditable_type', 'auditable_id',
        'before_value', 'after_value', 'ip_address',
    ];

    protected $casts = [
        'before_value' => 'array',
        'after_value' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Convenience helper so callers don't have to repeat the boilerplate
     * every time they write an audit entry.
     */
    public static function record(string $action, $auditable, ?array $before = null, ?array $after = null): self
    {
        return self::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'auditable_type' => get_class($auditable),
            'auditable_id' => $auditable->id,
            'before_value' => $before,
            'after_value' => $after,
            'ip_address' => request()->ip(),
        ]);
    }
}
