<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Suspect extends Model
{
    use HasFactory;

    protected $primaryKey = 'suspect_id';
    
    protected $fillable = [
        'full_name',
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
    public function caseSuspects(): HasMany
    {
        return $this->hasMany(CaseSuspect::class, 'suspect_id', 'suspect_id');
    }
}
