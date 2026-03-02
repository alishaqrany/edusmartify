<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseSectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'sort_order' => $this->sort_order,
            'is_visible' => $this->is_visible,
            'availability_start' => $this->availability_start?->toISOString(),
            'availability_end' => $this->availability_end?->toISOString(),
            'is_available' => $this->isAvailable(),
            // Activities will be added in Sprint 3
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
