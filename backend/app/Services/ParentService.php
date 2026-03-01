<?php

namespace App\Services;

use App\Enums\ParentRelationship;
use App\Enums\UserRole;
use App\Models\ParentStudent;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class ParentService
{
    /**
     * Get children linked to a parent.
     */
    public function getChildren(User $parent): Collection
    {
        return $parent->children()->get();
    }

    /**
     * Link a parent to a student.
     */
    public function linkChild(User $parent, string $studentEmail, string $relationship = 'guardian'): ParentStudent
    {
        $student = User::where('email', $studentEmail)
            ->role(UserRole::Student->value)
            ->firstOrFail();

        // Check if already linked
        $existing = ParentStudent::where('parent_id', $parent->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        return ParentStudent::create([
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'relationship' => $relationship,
            'is_approved' => false, // Requires admin approval
        ]);
    }

    /**
     * Unlink a parent from a student.
     */
    public function unlinkChild(User $parent, int $studentId): bool
    {
        return ParentStudent::where('parent_id', $parent->id)
            ->where('student_id', $studentId)
            ->delete() > 0;
    }

    /**
     * Approve a parent-student link.
     */
    public function approveLink(int $parentStudentId): ParentStudent
    {
        $record = ParentStudent::findOrFail($parentStudentId);
        $record->update(['is_approved' => true]);
        return $record;
    }
}
