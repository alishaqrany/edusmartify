<?php

namespace App\Models;

use App\Enums\EnrollmentMethod;
use App\Enums\EnrollmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'user_id',
        'status',
        'enrolled_at',
        'completed_at',
        'expires_at',
        'enrollment_method',
        'progress_percentage',
        'last_accessed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => EnrollmentStatus::class,
            'enrollment_method' => EnrollmentMethod::class,
            'enrolled_at' => 'datetime',
            'completed_at' => 'datetime',
            'expires_at' => 'datetime',
            'last_accessed_at' => 'datetime',
            'progress_percentage' => 'decimal:2',
        ];
    }

    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─────────────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', EnrollmentStatus::Active);
    }

    public function scopePending($query)
    {
        return $query->where('status', EnrollmentStatus::PendingApproval);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', EnrollmentStatus::Completed);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    // ─────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────

    public function isActive(): bool
    {
        return $this->status === EnrollmentStatus::Active;
    }

    public function isPending(): bool
    {
        return $this->status === EnrollmentStatus::PendingApproval;
    }

    public function approve(): void
    {
        $this->update([
            'status' => EnrollmentStatus::Active,
        ]);
    }

    public function suspend(): void
    {
        $this->update([
            'status' => EnrollmentStatus::Suspended,
        ]);
    }
}
