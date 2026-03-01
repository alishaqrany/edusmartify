<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoginSessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ip_address' => $this->ip_address,
            'user_agent' => $this->user_agent,
            'device_type' => $this->device_type?->value,
            'device_type_label' => $this->device_type?->label(),
            'logged_in_at' => $this->logged_in_at?->toISOString(),
            'logged_out_at' => $this->logged_out_at?->toISOString(),
            'is_successful' => $this->is_successful,
            'is_active' => is_null($this->logged_out_at),
        ];
    }
}
