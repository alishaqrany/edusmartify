<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'short_description' => $this->short_description,
            'thumbnail' => $this->thumbnail ? url('storage/' . $this->thumbnail) : null,
            'cover_image' => $this->cover_image ? url('storage/' . $this->cover_image) : null,
            'status' => $this->status?->value,
            'status_label' => $this->status?->label(),
            'visibility' => $this->visibility?->value,
            'enrollment_type' => $this->enrollment_type?->value,
            'enrollment_type_label' => $this->enrollment_type?->label(),
            'max_students' => $this->max_students,
            'start_date' => $this->start_date?->format('Y-m-d'),
            'end_date' => $this->end_date?->format('Y-m-d'),
            'enable_completion_tracking' => $this->enable_completion_tracking,
            'enable_discussions' => $this->enable_discussions,
            'enable_chat' => $this->enable_chat,
            'enable_social_feed' => $this->enable_social_feed,
            'is_full' => $this->is_full,
            'student_count' => $this->student_count,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'teachers' => UserResource::collection($this->whenLoaded('teachers')),
            'sections' => CourseSectionResource::collection($this->whenLoaded('sections')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
