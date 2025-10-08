<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $primaryKey = 'user_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'full_name',
        'phone_number',
        'profile_image',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'password' => 'hashed',
    ];

    /**
     * Get the profile image URL
     */
    public function getProfileImageUrlAttribute()
    {
        if ($this->profile_image) {
            return asset('storage/profile_images/' . $this->profile_image);
        }
        return null;
    }

    /**
     * Get the profile image or default avatar
     */
    public function getAvatarAttribute()
    {
        if ($this->profile_image) {
            return $this->profile_image_url;
        }
        return null;
    }

    
    public function reportedCases(): HasMany
    {
        return $this->hasMany(CaseModel::class, 'reported_by', 'user_id');
    }
    
    public function handledCases(): HasMany
    {
        return $this->hasMany(CaseModel::class, 'handled_by', 'user_id');
    }
    
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id', 'user_id');
    }
    
    public function approvedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'approved_by', 'user_id');
    }
    
    public function collectedEvidence(): HasMany
    {
        return $this->hasMany(Evidence::class, 'collected_by', 'user_id');
    }
    
    public function caseStatusChanges(): HasMany
    {
        return $this->hasMany(CaseStatusLog::class, 'changed_by', 'user_id');
    }
    
    public function reportFollowups(): HasMany
    {
        return $this->hasMany(ReportFollowup::class, 'submitted_by', 'user_id');
    }
    
    public function evidenceHistories(): HasMany
    {
        return $this->hasMany(EvidenceHistory::class, 'user_id', 'user_id');
    }

    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    
    public function isInvestigator(): bool
    {
        return $this->role === 'investigator';
    }
    
    public function isReporter(): bool
    {
        return $this->role === 'reporter';
    }

    /**
     * Find user by email for authentication
     */
    public function findForPassport($username)
    {
        return $this->where('email', $username)->orWhere('username', $username)->first();
    }
}
