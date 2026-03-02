<?php

namespace App\Services;

use App\Enums\CourseStatus;
use App\Models\Course;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class CourseService
{
    /**
     * List courses with filters and pagination.
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Course::with(['category', 'creator', 'teachers']);

        // Search
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter by category
        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // Filter by teacher
        if (! empty($filters['teacher_id'])) {
            $query->byTeacher($filters['teacher_id']);
        }

        // Filter by enrollment type
        if (! empty($filters['enrollment_type'])) {
            $query->where('enrollment_type', $filters['enrollment_type']);
        }

        // Published only for non-admin/teacher
        if (! empty($filters['published_only'])) {
            $query->published()->visible();
        }

        // Sort
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDir = $filters['sort_dir'] ?? 'desc';
        $allowedSorts = ['title', 'created_at', 'start_date', 'status'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'asc' ? 'asc' : 'desc');
        }

        return $query->paginate($perPage);
    }

    /**
     * Create a new course.
     */
    public function create(array $data, User $creator): Course
    {
        $data['created_by'] = $creator->id;

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
            $originalSlug = $data['slug'];
            $counter = 1;
            while (Course::where('slug', $data['slug'])->exists()) {
                $data['slug'] = "{$originalSlug}-{$counter}";
                $counter++;
            }
        }

        $course = Course::create($data);

        // Auto-assign creator as lead teacher
        $course->teachers()->attach($creator->id, ['role' => 'lead']);

        return $course->load(['category', 'creator', 'teachers']);
    }

    /**
     * Update a course.
     */
    public function update(Course $course, array $data): Course
    {
        if (isset($data['title']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
            $originalSlug = $data['slug'];
            $counter = 1;
            while (Course::where('slug', $data['slug'])->where('id', '!=', $course->id)->exists()) {
                $data['slug'] = "{$originalSlug}-{$counter}";
                $counter++;
            }
        }

        $course->update($data);

        return $course->fresh(['category', 'creator', 'teachers']);
    }

    /**
     * Delete a course (soft).
     */
    public function delete(Course $course): bool
    {
        return $course->delete();
    }

    /**
     * Duplicate a course with sections.
     */
    public function duplicate(Course $course, User $user): Course
    {
        $newCourse = $course->replicate(['uuid', 'slug']);
        $newCourse->title = $course->title . ' (نسخة)';
        $newCourse->slug = Str::slug($newCourse->title);
        $newCourse->status = CourseStatus::Draft;
        $newCourse->created_by = $user->id;
        $newCourse->save();

        // Duplicate sections
        foreach ($course->sections as $section) {
            $newSection = $section->replicate();
            $newSection->course_id = $newCourse->id;
            $newSection->save();
        }

        // Assign duplicator as lead teacher
        $newCourse->teachers()->attach($user->id, ['role' => 'lead']);

        return $newCourse->load(['category', 'creator', 'sections', 'teachers']);
    }

    /**
     * Get courses for the authenticated user (my courses).
     */
    public function myCourses(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return Course::whereHas('enrollments', function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->whereIn('status', ['active', 'completed']);
        })
            ->with(['category', 'creator'])
            ->withCount('enrollments')
            ->paginate($perPage);
    }

    /**
     * Get courses taught by user.
     */
    public function teachingCourses(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return Course::byTeacher($user->id)
            ->with(['category', 'sections'])
            ->withCount('enrollments')
            ->paginate($perPage);
    }
}
