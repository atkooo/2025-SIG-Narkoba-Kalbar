<?php

namespace App\Models;

use App\Helpers\CaseNumberGenerator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
        'unit',
    ];

    protected $casts = [
        'incident_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot method to handle automatic case number generation
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($case) {
            // Only generate case number if not already set
            if (empty($case->case_number)) {
                $case->case_number = CaseNumberGenerator::generate(
                    $case->incident_date,
                    $case->unit
                );
            }
        });
    }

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

    // Many-to-many relationships
    public function suspects(): BelongsToMany
    {
        return $this->belongsToMany(Suspect::class, 'case_suspects', 'case_id', 'suspect_id')
                    ->withPivot(['role_in_case', 'arrest_date', 'location_id', 'notes'])
                    ->withTimestamps();
    }
    
    public function additionalLocations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'case_locations', 'case_id', 'location_id')
                    ->withPivot(['location_role', 'description'])
                    ->withTimestamps();
    }

    // Get all locations from related reports
    public function getReportLocations()
    {
        return $this->reports()
            ->with('location')
            ->whereNotNull('location_id')
            ->get()
            ->pluck('location')
            ->filter()
            ->unique('location_id');
    }

    // Get primary location from reports (most common or first)
    public function getPrimaryLocationFromReports()
    {
        $locations = $this->getReportLocations();
        
        if ($locations->isEmpty()) {
            return null;
        }

        // Return the first location as primary
        return $locations->first();
    }

    // Get all unique locations from reports with their details
    public function getAllLocationsFromReports()
    {
        return $this->reports()
            ->with('location')
            ->whereNotNull('location_id')
            ->get()
            ->map(function ($report) {
                return [
                    'location' => $report->location,
                    'report_id' => $report->report_id,
                    'report_title' => $report->title,
                    'incident_datetime' => $report->incident_datetime,
                ];
            })
            ->filter(function ($item) {
                return $item['location'] !== null;
            })
            ->groupBy(function ($item) {
                return $item['location']->location_id;
            })
            ->map(function ($group) {
                $firstItem = $group->first();
                return [
                    'location' => $firstItem['location'],
                    'reports' => $group->map(function ($item) {
                        return [
                            'report_id' => $item['report_id'],
                            'title' => $item['report_title'],
                            'incident_datetime' => $item['incident_datetime'],
                        ];
                    }),
                    'report_count' => $group->count(),
                ];
            });
    }

    // Check if case has locations from reports
    public function hasLocationsFromReports(): bool
    {
        return $this->reports()->whereNotNull('location_id')->exists();
    }

    // New methods to better reflect case as parent of reports
    public function getReportCount(): int
    {
        return $this->reports()->count();
    }

    public function getApprovedReportsCount(): int
    {
        return $this->reports()->where('status', 'approved')->count();
    }

    public function getPendingReportsCount(): int
    {
        return $this->reports()->where('status', 'pending')->count();
    }

    public function getLatestReport()
    {
        return $this->reports()->latest('submitted_at')->first();
    }

    public function getFirstReport()
    {
        return $this->reports()->oldest('submitted_at')->first();
    }

    public function hasReports(): bool
    {
        return $this->reports()->exists();
    }

    public function getReportSummary(): array
    {
        $reports = $this->reports()->get();
        
        return [
            'total' => $reports->count(),
            'approved' => $reports->where('status', 'approved')->count(),
            'pending' => $reports->where('status', 'pending')->count(),
            'rejected' => $reports->where('status', 'rejected')->count(),
            'need_info' => $reports->where('status', 'need_info')->count(),
            'public_reports' => $reports->where('report_type', 'laporan_masyarakat')->count(),
            'internal_reports' => $reports->where('report_type', 'laporan_internal')->count(),
            'confidential_reports' => $reports->where('is_confidential', true)->count(),
            'anonymous_reports' => $reports->where('is_anonymous', true)->count(),
        ];
    }

    public function getCaseStatusFromReports(): string
    {
        if (!$this->hasReports()) {
            return 'no_reports';
        }

        $reports = $this->reports()->get();
        
        // If all reports are approved, case can be considered investigated
        if ($reports->where('status', 'approved')->count() === $reports->count()) {
            return 'investigated';
        }
        
        // If any reports are pending, case is under review
        if ($reports->where('status', 'pending')->isNotEmpty()) {
            return 'under_review';
        }
        
        // If any reports need info, case needs more information
        if ($reports->where('status', 'need_info')->isNotEmpty()) {
            return 'needs_info';
        }
        
        return 'in_progress';
    }

    public function getCaseTimeline(): array
    {
        $timeline = [];
        
        // Add case creation
        $timeline[] = [
            'date' => $this->created_at,
            'type' => 'case_created',
            'title' => 'Kasus Dibuat',
            'description' => "Kasus {$this->case_number} dibuat",
            'user' => $this->handler,
        ];
        
        // Add reports
        foreach ($this->reports()->with('reporter')->orderBy('submitted_at')->get() as $report) {
            $timeline[] = [
                'date' => $report->submitted_at,
                'type' => 'report_submitted',
                'title' => 'Laporan Dikirim',
                'description' => "Laporan: {$report->title}",
                'user' => $report->reporter,
                'report' => $report,
            ];
            
            if ($report->approved_at) {
                $timeline[] = [
                    'date' => $report->approved_at,
                    'type' => 'report_approved',
                    'title' => 'Laporan Disetujui',
                    'description' => "Laporan: {$report->title} disetujui",
                    'user' => $report->approver,
                    'report' => $report,
                ];
            }
        }
        
        // Add status changes
        foreach ($this->statusLogs()->with('changedBy')->orderBy('changed_at')->get() as $log) {
            $timeline[] = [
                'date' => $log->changed_at,
                'type' => 'status_changed',
                'title' => 'Status Diubah',
                'description' => "Status berubah dari {$log->old_status} ke {$log->new_status}",
                'user' => $log->changedBy,
                'reason' => $log->reason_for_change,
            ];
        }
        
        // Sort by date
        usort($timeline, function($a, $b) {
            return $a['date'] <=> $b['date'];
        });
        
        return $timeline;
    }

    /**
     * Get case number components for display and filtering
     * 
     * @return array
     */
    public function getCaseNumberComponents()
    {
        return CaseNumberGenerator::parse($this->case_number) ?? [];
    }

    /**
     * Get the sequence number from case number
     * 
     * @return int|null
     */
    public function getSequenceNumber()
    {
        $components = $this->getCaseNumberComponents();
        return $components['sequence'] ?? null;
    }

    /**
     * Get the Roman month from case number
     * 
     * @return string|null
     */
    public function getRomanMonth()
    {
        $components = $this->getCaseNumberComponents();
        return $components['month_roman'] ?? null;
    }

    /**
     * Get the year from case number
     * 
     * @return int|null
     */
    public function getCaseYear()
    {
        $components = $this->getCaseNumberComponents();
        return $components['year'] ?? null;
    }

    /**
     * Check if case number is valid format
     * 
     * @return bool
     */
    public function hasValidCaseNumber()
    {
        return CaseNumberGenerator::isValid($this->case_number);
    }

    /**
     * Scope to filter by year
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $year
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByYear($query, $year)
    {
        return $query->whereYear('incident_date', $year);
    }

    /**
     * Scope to filter by month
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $month
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByMonth($query, $month)
    {
        return $query->whereMonth('incident_date', $month);
    }

    /**
     * Scope to filter by unit
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $unit
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByUnit($query, $unit)
    {
        return $query->where('case_number', 'like', "%{$unit}%");
    }

    // Additional useful scopes
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['dilaporkan', 'investigasi', 'pengembangan']);
    }
    
    public function scopeClosed($query)
    {
        return $query->where('status', 'ditutup');
    }
    
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
    
    public function scopeWithReports($query)
    {
        return $query->has('reports');
    }
    
    public function scopeWithoutReports($query)
    {
        return $query->doesntHave('reports');
    }
    
    public function scopeWithSuspects($query)
    {
        return $query->has('suspects');
    }
    
    public function scopeWithEvidence($query)
    {
        return $query->has('evidence');
    }
}
