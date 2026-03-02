<?php

namespace App\Observers;

use App\Models\Course;
use Illuminate\Support\Str;

class CourseObserver
{
    /**
     * Handle the Course "creating" event.
     */
    public function creating(Course $course): void
    {
        if (empty($course->uuid)) {
            $course->uuid = (string) Str::uuid();
        }

        if (empty($course->slug)) {
            $course->slug = Str::slug($course->title);
            $originalSlug = $course->slug;
            $counter = 1;
            while (Course::where('slug', $course->slug)->exists()) {
                $course->slug = "{$originalSlug}-{$counter}";
                $counter++;
            }
        }
    }
}
