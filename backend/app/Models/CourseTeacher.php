<?php

namespace App\Models;

use App\Enums\TeacherRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseTeacher extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'course_id',
        'user_id',
        'role',
    ];

    protected function casts(): array
    {
        return [
            'role' => TeacherRole::class,
            'created_at' => 'datetime',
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
}
