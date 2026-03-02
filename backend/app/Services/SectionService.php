<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseSection;

class SectionService
{
    /**
     * Get sections for a course.
     */
    public function getByCourse(Course $course, bool $visibleOnly = false)
    {
        $query = $course->sections()->ordered();

        if ($visibleOnly) {
            $query->visible()->available();
        }

        return $query->get();
    }

    /**
     * Create a new section.
     */
    public function create(Course $course, array $data): CourseSection
    {
        // Set sort order to last
        if (! isset($data['sort_order'])) {
            $data['sort_order'] = $course->sections()->max('sort_order') + 1;
        }

        $data['course_id'] = $course->id;

        return CourseSection::create($data);
    }

    /**
     * Update a section.
     */
    public function update(CourseSection $section, array $data): CourseSection
    {
        $section->update($data);

        return $section->fresh();
    }

    /**
     * Delete a section.
     */
    public function delete(CourseSection $section): bool
    {
        return $section->delete();
    }

    /**
     * Reorder sections within a course.
     */
    public function reorder(Course $course, array $orderedIds): void
    {
        foreach ($orderedIds as $index => $id) {
            CourseSection::where('id', $id)
                ->where('course_id', $course->id)
                ->update(['sort_order' => $index]);
        }
    }
}
