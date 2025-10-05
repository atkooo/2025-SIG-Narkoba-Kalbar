<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class DrugType extends Model
{
    use HasFactory;

    protected $primaryKey = 'drug_type_id';
    
    protected $fillable = [
        'drug_name',
        'category',
        'unit',
        'description',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function evidence(): HasMany
    {
        return $this->hasMany(Evidence::class, 'drug_type_id', 'drug_type_id');
    }

    public function evidenceHistories(): HasManyThrough
    {
        return $this->hasManyThrough(EvidenceHistory::class, Evidence::class, 'drug_type_id', 'evidence_id');
    }
}
