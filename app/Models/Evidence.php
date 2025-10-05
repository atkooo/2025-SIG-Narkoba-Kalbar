<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evidence extends Model
{
    use HasFactory;

    protected $primaryKey = 'evidence_id';
    
    protected $fillable = [
        'case_id',
        'drug_type_id',
        'quantity',
        'description',
        'location_id',
        'storage_location',
        'collected_at',
        'collected_by',
        'status',
        'photos',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'collected_at' => 'datetime',
        'photos' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function case(): BelongsTo
    {
        return $this->belongsTo(CaseModel::class, 'case_id', 'case_id');
    }

    public function drugType(): BelongsTo
    {
        return $this->belongsTo(DrugType::class, 'drug_type_id', 'drug_type_id');
    }

    public function collectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'collected_by', 'user_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id', 'location_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(EvidenceHistory::class, 'evidence_id', 'evidence_id');
    }
}
