<?php

namespace App\Http\Requests\Course;

use App\Enums\CourseStatus;
use App\Enums\CourseVisibility;
use App\Enums\EnrollmentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $courseId = $this->route('course')?->id ?? $this->route('course');

        return [
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['sometimes', 'required', 'string', 'max:500'],
            'slug' => ['nullable', 'string', 'max:500', 'unique:courses,slug,' . $courseId],
            'description' => ['nullable', 'string'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'status' => ['nullable', new Enum(CourseStatus::class)],
            'visibility' => ['nullable', new Enum(CourseVisibility::class)],
            'password' => ['nullable', 'string', 'max:255'],
            'enrollment_type' => ['nullable', new Enum(EnrollmentType::class)],
            'enrollment_key' => ['nullable', 'string', 'max:100'],
            'max_students' => ['nullable', 'integer', 'min:1'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'enable_completion_tracking' => ['nullable', 'boolean'],
            'enable_discussions' => ['nullable', 'boolean'],
            'enable_chat' => ['nullable', 'boolean'],
            'enable_social_feed' => ['nullable', 'boolean'],
        ];
    }
}
