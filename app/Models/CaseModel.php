<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CaseModel extends Model
{
    use HasFactory;

    protected $table = 'cases'; // Specify the actual table name since we're using CaseModel for class name
    
    protected $primaryKey = 'case_id';
    
    protected $fillable = [
        'case_number',
        'incident_date',
        'location_id',
        'status',
        'source',
        'reported_by',
        'handled_by',
        'description',
    ];

    protected $casts = [
        'incident_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by', 'user_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by', 'user_id');
    }

    public function caseSuspects(): HasMany
    {
        return $this->hasMany(CaseSuspect::class, 'case_id', 'case_id');
    }

    public function evidence(): HasMany
    {
        return $this->hasMany(Evidence::class, 'case_id', 'case_id');
    }

    public function caseLocations(): HasMany
    {
        return $this->hasMany(CaseLocation::class, 'case_id', 'case_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'case_id', 'case_id');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(CaseStatusLog::class, 'case_id', 'case_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id', 'location_id');
    }
}
