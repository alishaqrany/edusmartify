<?php

namespace App\Services;

use App\Enums\EnrollmentMethod;
use App\Enums\EnrollmentStatus;
use App\Enums\EnrollmentType;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EnrollmentService
{
    /**
     * Enroll a user in a course.
     */
    public function enroll(Course $course, User $user, ?string $key = null): Enrollment
    {
        // Determine status based on enrollment type
        $status = match ($course->enrollment_type) {
            EnrollmentType::Approval => EnrollmentStatus::PendingApproval,
            default => EnrollmentStatus::Active,
        };

        // Verify enrollment key if required
        if ($course->enrollment_type === EnrollmentType::Key) {
            if ($key !== $course->enrollment_key) {
                throw new \InvalidArgumentException(__('مفتاح التسجيل غير صحيح'));
            }
        }

        // Determine enrollment method
        $method = match ($course->enrollment_type) {
            EnrollmentType::Open => EnrollmentMethod::Self,
            EnrollmentType::Approval => EnrollmentMethod::Self,
            EnrollmentType::Payment => EnrollmentMethod::Payment,
            EnrollmentType::Key => EnrollmentMethod::Key,
        };

        return Enrollment::create([
            'course_id' => $course->id,
            'user_id' => $user->id,
            'status' => $status,
            'enrollment_method' => $method,
            'enrolled_at' => now(),
        ]);
    }

    /**
     * Unenroll a user from a course.
     */
    public function unenroll(Course $course, User $user): bool
    {
        return Enrollment::where('course_id', $course->id)
            ->where('user_id', $user->id)
            ->delete() > 0;
    }

    /**
     * Approve a pending enrollment.
     */
    public function approve(Enrollment $enrollment): Enrollment
    {
        $enrollment->update([
            'status' => EnrollmentStatus::Active,
        ]);

        return $enrollment->fresh();
    }

    /**
     * Reject a pending enrollment.
     */
    public function reject(Enrollment $enrollment): bool
    {
        return $enrollment->delete();
    }

    /**
     * Suspend an enrollment.
     */
    public function suspend(Enrollment $enrollment): Enrollment
    {
        $enrollment->update([
            'status' => EnrollmentStatus::Suspended,
        ]);

        return $enrollment->fresh();
    }

    /**
     * Get students for a course.
     */
    public function getStudents(Course $course, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Enrollment::where('course_id', $course->id)
            ->with('user');

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('enrolled_at', 'desc')->paginate($perPage);
    }

    /**
     * Manual enrollment by admin/teacher.
     */
    public function manualEnroll(Course $course, User $user): Enrollment
    {
        return Enrollment::create([
            'course_id' => $course->id,
            'user_id' => $user->id,
            'status' => EnrollmentStatus::Active,
            'enrollment_method' => EnrollmentMethod::Manual,
            'enrolled_at' => now(),
        ]);
    }
}
