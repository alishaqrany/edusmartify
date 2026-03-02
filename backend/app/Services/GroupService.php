<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseGroup;
use App\Models\User;

class GroupService
{
    /**
     * Get groups for a course.
     */
    public function getByCourse(Course $course)
    {
        return $course->groups()->withCount('members')->get();
    }

    /**
     * Create a group.
     */
    public function create(Course $course, array $data): CourseGroup
    {
        $data['course_id'] = $course->id;

        return CourseGroup::create($data);
    }

    /**
     * Update a group.
     */
    public function update(CourseGroup $group, array $data): CourseGroup
    {
        $group->update($data);

        return $group->fresh();
    }

    /**
     * Delete a group.
     */
    public function delete(CourseGroup $group): bool
    {
        return $group->delete();
    }

    /**
     * Add a member to a group.
     */
    public function addMember(CourseGroup $group, User $user): void
    {
        $group->members()->syncWithoutDetaching([$user->id]);
    }

    /**
     * Remove a member from a group.
     */
    public function removeMember(CourseGroup $group, User $user): void
    {
        $group->members()->detach($user->id);
    }

    /**
     * Sync members of a group.
     */
    public function syncMembers(CourseGroup $group, array $userIds): void
    {
        $group->members()->sync($userIds);
    }
}
