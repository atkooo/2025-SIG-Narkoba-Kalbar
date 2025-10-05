<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $primaryKey = 'location_id';
    
    protected $fillable = [
        'location_name',
        'address',
        'district',
        'regency',
        'province',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'latitude' => 'decimal:6',
        'longitude' => 'decimal:6',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function caseLocations(): HasMany
    {
        return $this->hasMany(CaseLocation::class, 'location_id', 'location_id');
    }

    public function cases(): HasMany
    {
        return $this->hasMany(CaseModel::class, 'location_id', 'location_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'location_id', 'location_id');
    }
    
    public function evidence(): HasMany
    {
        return $this->hasMany(Evidence::class, 'location_id', 'location_id');
    }
    
    public function arrestedSuspects(): HasMany
    {
        return $this->hasMany(CaseSuspect::class, 'location_id', 'location_id');
    }

    // Scopes
    public function scopeByRegency($query, $regency)
    {
        return $query->where('regency', $regency);
    }
    
    public function scopeByDistrict($query, $district)
    {
        return $query->where('district', $district);
    }
    
    public function scopeByProvince($query, $province)
    {
        return $query->where('province', $province);
    }
    
    public function scopeWithCoordinates($query)
    {
        return $query->whereNotNull('latitude')->whereNotNull('longitude');
    }

    // Helper methods
    public function getFullAddress(): string
    {
        return $this->address . ', ' . $this->district . ', ' . $this->regency . ', ' . $this->province;
    }
    
    public function hasCoordinates(): bool
    {
        return !is_null($this->latitude) && !is_null($this->longitude);
    }
    
    public function getCoordinates(): array
    {
        return [
            'latitude' => $this->latitude,
            'longitude' => $this->longitude
        ];
    }
}
