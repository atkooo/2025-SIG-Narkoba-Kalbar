<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportFollowup extends Model
{
    use HasFactory;

    protected $primaryKey = 'followup_id';
    
    protected $fillable = [
        'report_id',
        'additional_info',
        'attachment',
        'submitted_at',
        'submitted_by',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'report_id', 'report_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by', 'user_id');
    }

    // Helper methods
    public function hasAttachment(): bool
    {
        return !is_null($this->attachment);
    }

    public function isImage(): bool
    {
        if (!$this->hasAttachment()) {
            return false;
        }

        $extension = strtolower(pathinfo($this->attachment, PATHINFO_EXTENSION));
        return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    }

    public function getAttachmentUrl(): string
    {
        if (!$this->hasAttachment()) {
            return '';
        }

        return \Storage::url($this->attachment);
    }

    public function getAttachmentName(): string
    {
        if (!$this->hasAttachment()) {
            return '';
        }

        return basename($this->attachment);
    }

    public function getAttachmentSize(): string
    {
        if (!$this->hasAttachment()) {
            return '';
        }

        $filePath = storage_path('app/public/' . $this->attachment);
        if (!file_exists($filePath)) {
            return '';
        }

        $bytes = filesize($filePath);
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
