<?php

namespace App\Models;

use App\Enums\CourseStatus;
use App\Enums\CourseVisibility;
use App\Enums\EnrollmentType;
use App\Models\Concerns\HasUuid;
use App\Models\Concerns\Trackable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory, HasUuid, SoftDeletes, Trackable;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'short_description',
        'thumbnail',
        'cover_image',
        'status',
        'visibility',
        'password',
        'enrollment_type',
        'enrollment_key',
        'max_students',
        'start_date',
        'end_date',
        'enable_completion_tracking',
        'enable_discussions',
        'enable_chat',
        'enable_social_feed',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => CourseStatus::class,
            'visibility' => CourseVisibility::class,
            'enrollment_type' => EnrollmentType::class,
            'max_students' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'enable_completion_tracking' => 'boolean',
            'enable_discussions' => 'boolean',
            'enable_chat' => 'boolean',
            'enable_social_feed' => 'boolean',
        ];
    }

    protected $hidden = [
        'password',
        'enrollment_key',
    ];

    // ─────────────────────────────────────────────
    // Boot
    // ─────────────────────────────────────────────

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Course $course) {
            if (empty($course->slug)) {
                $course->slug = Str::slug($course->title);
                $originalSlug = $course->slug;
                $counter = 1;
                while (static::where('slug', $course->slug)->exists()) {
                    $course->slug = "{$originalSlug}-{$counter}";
                    $counter++;
                }
            }
        });
    }

    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(CourseSection::class)->orderBy('sort_order');
    }

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_teachers')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function leadTeachers(): BelongsToMany
    {
        return $this->teachers()->wherePivot('role', 'lead');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withPivot('status', 'enrolled_at', 'progress_percentage', 'enrollment_method')
            ->withTimestamps();
    }

    public function activeStudents(): BelongsToMany
    {
        return $this->students()->wherePivot('status', 'active');
    }

    public function groups(): HasMany
    {
        return $this->hasMany(CourseGroup::class);
    }

    // ─────────────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('status', CourseStatus::Published);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', CourseStatus::Draft);
    }

    public function scopeVisible($query)
    {
        return $query->where('visibility', '!=', CourseVisibility::Private);
    }

    public function scopeByCategory($query, int $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByTeacher($query, int $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('created_by', $userId)
              ->orWhereHas('teachers', fn ($q) => $q->where('user_id', $userId));
        });
    }

    // ─────────────────────────────────────────────
    // Accessors
    // ─────────────────────────────────────────────

    public function getIsFullAttribute(): bool
    {
        if ($this->max_students === null) {
            return false;
        }

        return $this->activeStudents()->count() >= $this->max_students;
    }

    public function getStudentCountAttribute(): int
    {
        return $this->activeStudents()->count();
    }

    // ─────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────

    public function isPublished(): bool
    {
        return $this->status === CourseStatus::Published;
    }

    public function isDraft(): bool
    {
        return $this->status === CourseStatus::Draft;
    }

    public function isTeacher(User $user): bool
    {
        return $this->created_by === $user->id
            || $this->teachers()->where('user_id', $user->id)->exists();
    }

    public function isEnrolled(User $user): bool
    {
        return $this->enrollments()
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'completed'])
            ->exists();
    }

    public function canEnroll(User $user): bool
    {
        if ($this->isEnrolled($user)) {
            return false;
        }

        if ($this->is_full) {
            return false;
        }

        if (! $this->isPublished()) {
            return false;
        }

        return true;
    }
}
