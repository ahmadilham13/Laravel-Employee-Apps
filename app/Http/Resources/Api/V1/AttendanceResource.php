<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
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
            'date' => $this->date->toDateString(),
            'checkin_time' => $this->checkin_time ? substr($this->checkin_time, 0, 5) : null,
            'checkout_time' => $this->checkout_time ? substr($this->checkout_time, 0, 5) : null,
            'checkin_latitude' => $this->checkin_latitude ? (float) $this->checkin_latitude : null,
            'checkin_longitude' => $this->checkin_longitude ? (float) $this->checkin_longitude : null,
            'checkout_latitude' => $this->checkout_latitude ? (float) $this->checkout_latitude : null,
            'checkout_longitude' => $this->checkout_longitude ? (float) $this->checkout_longitude : null,
            'checkin_status' => $this->checkin_status,
            'checkout_status' => $this->checkout_status,
            'early_leaving_reason' => $this->early_leaving_reason,
        ];
    }
}
