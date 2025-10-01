<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\CaseModel;

class Report extends Model
{
    use HasFactory;

    protected $primaryKey = 'report_id';
    
    protected $fillable = [
        'case_id',
        'reporter_id',
        'report_type',
        'report_content',
        'attachment',
        'submitted_at',
        'status',
        'approved_by',
        'approved_at',
        'admin_notes',
        'report_number',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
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
}
