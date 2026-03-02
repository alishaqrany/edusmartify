<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'title' => $this->title,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'thumbnail' => $this->thumbnail ? url('storage/' . $this->thumbnail) : null,
            'status' => $this->status?->value,
            'status_label' => $this->status?->label(),
            'visibility' => $this->visibility?->value,
            'enrollment_type' => $this->enrollment_type?->value,
            'enrollment_type_label' => $this->enrollment_type?->label(),
            'max_students' => $this->max_students,
            'start_date' => $this->start_date?->format('Y-m-d'),
            'end_date' => $this->end_date?->format('Y-m-d'),
            'is_full' => $this->is_full,
            'student_count' => $this->whenCounted('enrollments', $this->student_count ?? null),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'teachers' => UserResource::collection($this->whenLoaded('teachers')),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
