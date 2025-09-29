<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\CaseModel;

class CaseSuspect extends Model
{
    use HasFactory;

    // Remove custom primary key - use default 'id'
    
    protected $fillable = [
        'case_id',
        'suspect_id',
        'role_in_case',
        'arrest_date',
        'arrest_location',
        'notes',
    ];

    protected $casts = [
        'arrest_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function case(): BelongsTo
    {
        return $this->belongsTo(CaseModel::class, 'case_id', 'case_id');
    }

    public function suspect(): BelongsTo
    {
        return $this->belongsTo(Suspect::class, 'suspect_id', 'suspect_id');
    }
}
