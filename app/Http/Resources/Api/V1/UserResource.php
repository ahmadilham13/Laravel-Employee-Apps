<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'profile_photo_url' => $this->profile_photo_url,
            'roles' => $this->roles->pluck('name'),
            'permissions' => $this->getAllPermissions()->pluck('name'),
            'contract' => $this->contract ? [
                'id' => $this->contract->id,
                'name' => $this->contract->name,
                'work_type' => $this->contract->work_type,
                'checkin_start' => substr($this->contract->checkin_start, 0, 5),
                'checkin_end' => substr($this->contract->checkin_end, 0, 5),
                'checkout_time' => substr($this->contract->checkout_time, 0, 5),
            ] : null,
        ];
    }
}
