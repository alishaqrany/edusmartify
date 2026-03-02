<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    /**
     * Super admins can do anything.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('courses.view');
    }

    public function view(User $user, Course $course): bool
    {
        // Published courses are visible to everyone
        if ($course->isPublished()) {
            return true;
        }

        // Course teacher can always see
        if ($course->isTeacher($user)) {
            return true;
        }

        // Enrolled students can see
        if ($course->isEnrolled($user)) {
            return true;
        }

        return $user->can('courses.view');
    }

    public function create(User $user): bool
    {
        return $user->can('courses.create') || $user->isTeacher();
    }

    public function update(User $user, Course $course): bool
    {
        // Course teacher can update
        if ($course->isTeacher($user)) {
            return true;
        }

        return $user->can('courses.edit');
    }

    public function delete(User $user, Course $course): bool
    {
        // Only creator or admin can delete
        if ($course->created_by === $user->id) {
            return true;
        }

        return $user->can('courses.delete');
    }

    public function duplicate(User $user, Course $course): bool
    {
        return $this->create($user);
    }

    public function manageSections(User $user, Course $course): bool
    {
        return $this->update($user, $course);
    }

    public function manageStudents(User $user, Course $course): bool
    {
        if ($course->isTeacher($user)) {
            return true;
        }

        return $user->can('courses.edit');
    }

    public function manageGroups(User $user, Course $course): bool
    {
        return $this->manageStudents($user, $course);
    }

    public function enroll(User $user, Course $course): bool
    {
        return $course->canEnroll($user);
    }
}
