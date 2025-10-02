<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\CaseModel;

class Report extends Model
{
    use HasFactory;

    protected $primaryKey = 'report_id';
    
    protected $fillable = [
        'case_id',
        'reporter_id',
        'report_type',
        'title',
        'report_content',
        'attachment',
        'submitted_at',
        'status',
        'approved_by',
        'approved_at',
        'admin_notes',
        'requested_info',
        'info_requested_at',
        'report_number',
        'incident_datetime',
        'location_id',
        'is_confidential',
        'is_anonymous',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'info_requested_at' => 'datetime',
        'incident_datetime' => 'datetime',
        'is_confidential' => 'boolean',
        'is_anonymous' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function case(): BelongsTo
    {
        return $this->belongsTo(CaseModel::class, 'case_id', 'case_id');
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id', 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'user_id');
    }

    public function followups(): HasMany
    {
        return $this->hasMany(ReportFollowup::class, 'report_id', 'report_id')->orderBy('submitted_at', 'desc');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id', 'location_id');
    }

    // Helper methods
    public function hasCase(): bool
    {
        return !is_null($this->case_id);
    }

    public function isPublicReport(): bool
    {
        return is_null($this->case_id);
    }

    public function needsInfo(): bool
    {
        return $this->status === 'need_info';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function getStatusLabel(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu Review',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'need_info' => 'Perlu Info Tambahan',
            default => 'Tidak Diketahui'
        };
    }

    public function getStatusColor(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
            'need_info' => 'info',
            default => 'secondary'
        };
    }

    // New helper methods for additional fields
    public function isConfidential(): bool
    {
        return $this->is_confidential;
    }

    public function isAnonymous(): bool
    {
        return $this->is_anonymous;
    }

    public function hasLocation(): bool
    {
        return !is_null($this->location_id) && 
               $this->location && 
               !is_null($this->location->latitude) && 
               !is_null($this->location->longitude);
    }

    public function getLocationString(): string
    {
        if ($this->hasLocation() && $this->location) {
            return $this->location->location_name . ' - ' . $this->location->address;
        }
        return 'Lokasi tidak tersedia';
    }

    public function getLatitude(): ?float
    {
        return $this->location ? $this->location->latitude : null;
    }

    public function getLongitude(): ?float
    {
        return $this->location ? $this->location->longitude : null;
    }

    public function getFormattedIncidentDateTime(): string
    {
        if ($this->incident_datetime) {
            return $this->incident_datetime->format('d F Y, H:i');
        }
        return 'Tanggal tidak tersedia';
    }

    public function getConfidentialityLabel(): string
    {
        if ($this->is_anonymous) {
            return 'Laporan Anonim';
        } elseif ($this->is_confidential) {
            return 'Laporan Rahasia';
        } else {
            return 'Laporan Publik';
        }
    }

    public function getConfidentialityColor(): string
    {
        if ($this->is_anonymous) {
            return 'secondary';
        } elseif ($this->is_confidential) {
            return 'warning';
        } else {
            return 'success';
        }
    }

    // Follow-up helper methods
    public function hasFollowups(): bool
    {
        return $this->followups()->exists();
    }

    public function getLatestFollowup(): ?ReportFollowup
    {
        return $this->followups()->latest('submitted_at')->first();
    }
}
