<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $primaryKey = 'user_id';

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

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'password' => 'hashed',
    ];

    public function getProfileImageUrlAttribute()
    {
        if ($this->profile_image) {
            return asset('storage/profile_images/' . $this->profile_image);
        }
        return null;
    }

    public function getAvatarAttribute()
    {
        if ($this->profile_image) {
            return $this->profile_image_url;
        }
        return null;
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_role', 'user_id', 'role_id');
    }

    public function permissions()
    {
        $roleIds = $this->roles()->pluck('roles.id');
        return Permission::whereHas('roles', function($query) use ($roleIds) {
            $query->whereIn('roles.id', $roleIds);
        });
    }

    public function hasRole(string $role): bool
    {

        return $this->role === $role || $this->roles()->where('name', $role)->exists();
    }

    public function hasAnyRole(array $roles): bool
    {
        return $this->roles()->whereIn('name', $roles)->exists();
    }

    public function hasPermission(string $permission): bool
    {
        return $this->permissions()->where('name', $permission)->exists();
    }

    public function hasAnyPermission(array $permissions): bool
    {
        return $this->permissions()->whereIn('name', $permissions)->exists();
    }

    public function assignRole(Role $role): void
    {
        $this->roles()->syncWithoutDetaching([$role->id]);
    }

    public function removeRole(Role $role): void
    {
        $this->roles()->detach($role->id);
    }

    public function syncRoles(array $roleIds): void
    {
        $this->roles()->sync($roleIds);
    }

    public function getAllPermissions()
    {
        return $this->permissions()->get();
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
    
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function findForPassport($username)
    {
        return $this->where('email', $username)->orWhere('username', $username)->first();
    }
}
