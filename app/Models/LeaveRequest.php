<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Carbon\Carbon;

class LeaveRequest extends Model
{
    use HasFactory;

    /**
     * Leave request status constants
     */
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_id',
        'reason',
        'leave_type',
        'start_date',
        'end_date',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the student that owns the leave request.
     *
     * @return BelongsTo
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Functional Requirements
    |--------------------------------------------------------------------------
    */

    /**
     * Calculate total leave duration in days.
     *
     * @return int
     */
    public function getDurationAttribute(): int
    {
        if (!$this->start_date || !$this->end_date) {
            return 0;
        }

        // Adding 1 to include both start and end days in the duration
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Check if leave is approved.
     *
     * @return bool
     */
    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Check if leave is pending.
     *
     * @return bool
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if leave is rejected.
     *
     * @return bool
     */
    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * Check if leave is cancelled.
     *
     * @return bool
     */
    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Check if leave is expired (based on end_date).
     *
     * @return bool
     */
    public function isExpired(): bool
    {
        if (!$this->end_date) {
            return false;
        }

        // Assuming leave is expired if today is past the end date
        return $this->end_date->isPast();
    }

    /**
     * Check if leave is long leave (more than 7 days).
     *
     * @return bool
     */
    public function isLongLeave(): bool
    {
        return $this->duration > 7;
    }

    /**
     * Check if leave is short leave (1 to 3 days).
     *
     * @return bool
     */
    public function isShortLeave(): bool
    {
        return $this->duration >= 1 && $this->duration <= 3;
    }

    /*
    |--------------------------------------------------------------------------
    | UI Helper Attributes
    |--------------------------------------------------------------------------
    */

    /**
     * Return status color (green, red, yellow, gray).
     *
     * @return string
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'green',
            self::STATUS_REJECTED => 'red',
            self::STATUS_PENDING => 'yellow',
            self::STATUS_CANCELLED => 'gray',
            default => 'gray',
        };
    }

    /**
     * Return short version of reason.
     *
     * @return string
     */
    public function getShortReasonAttribute(): string
    {
        return Str::limit($this->reason, 50, '...');
    }

    /**
     * Format leave type properly (capitalize first letter).
     *
     * @return string
     */
    public function getFormattedLeaveTypeAttribute(): string
    {
        return Str::ucfirst(Str::replace('_', ' ', $this->leave_type ?? ''));
    }
}