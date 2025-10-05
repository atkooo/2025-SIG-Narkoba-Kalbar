<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Suspect extends Model
{
    use HasFactory;

    protected $primaryKey = 'suspect_id';
    
    protected $fillable = [
        'full_name',
        'original_name',
        'nik',
        'alias',
        'father_name',
        'nationality',
        'date_of_birth',
        'birth_place',
        'age',
        'address',
        'occupation',
        'phone_number',
        'gender',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function cases(): BelongsToMany
    {
        return $this->belongsToMany(CaseModel::class, 'case_suspects', 'suspect_id', 'case_id')
                    ->withPivot(['role_in_case', 'arrest_date', 'location_id', 'notes'])
                    ->withTimestamps();
    }

    public function caseSuspects(): HasMany
    {
        return $this->hasMany(CaseSuspect::class, 'suspect_id', 'suspect_id');
    }

    public function arrestLocations(): HasMany
    {
        return $this->hasMany(CaseSuspect::class, 'suspect_id', 'suspect_id')
                    ->whereNotNull('location_id')
                    ->with('location');
    }

    // Scopes
    public function scopeByGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }
    
    public function scopeByAgeRange($query, $minAge, $maxAge)
    {
        return $query->whereBetween('age', [$minAge, $maxAge]);
    }
    
    public function scopeByRole($query, $role)
    {
        return $query->whereHas('caseSuspects', function($q) use ($role) {
            $q->where('role_in_case', $role);
        });
    }

    // Helper methods
    public function isMainSuspect(): bool
    {
        return $this->caseSuspects()->where('role_in_case', 'pelaku_utama')->exists();
    }
    
    public function getLatestCase()
    {
        return $this->cases()->latest('incident_date')->first();
    }
    
    public function getCaseCount(): int
    {
        return $this->cases()->count();
    }
}
