<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvidenceHistory extends Model
{
    use HasFactory;

    protected $primaryKey = 'history_id';

    protected $fillable = [
        'evidence_id',
        'action',
        'field_name',
        'old_value',
        'new_value',
        'description',
        'user_id',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function evidence(): BelongsTo
    {
        return $this->belongsTo(Evidence::class, 'evidence_id', 'evidence_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Helper methods
    public static function logAction($evidenceId, $action, $fieldName = null, $oldValue = null, $newValue = null, $description = null, $metadata = null)
    {
        return self::create([
            'evidence_id' => $evidenceId,
            'action' => $action,
            'field_name' => $fieldName,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'description' => $description,
            'user_id' => auth()->id(),
            'metadata' => $metadata,
        ]);
    }
}
