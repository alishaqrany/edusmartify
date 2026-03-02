<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'description',
        'sort_order',
        'is_visible',
        'availability_start',
        'availability_end',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
            'availability_start' => 'datetime',
            'availability_end' => 'datetime',
        ];
    }

    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // Activities will be added in Sprint 3
    // public function activities(): HasMany
    // {
    //     return $this->hasMany(Activity::class, 'section_id')->orderBy('sort_order');
    // }

    // ─────────────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────────────

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function scopeAvailable($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('availability_start')
              ->orWhere('availability_start', '<=', now());
        })->where(function ($q) {
            $q->whereNull('availability_end')
              ->orWhere('availability_end', '>=', now());
        });
    }

    // ─────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────

    public function isAvailable(): bool
    {
        if ($this->availability_start && $this->availability_start->isFuture()) {
            return false;
        }

        if ($this->availability_end && $this->availability_end->isPast()) {
            return false;
        }

        return true;
    }
}
