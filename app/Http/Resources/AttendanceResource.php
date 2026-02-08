<?php

namespace App\Http\Resources;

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
            'user_id' => $this->user_id,
            'user_name' => $this->user?->name,
            'biometric_id' => $this->biometric_id,
            'timestamp' => $this->timestamp->toDateTimeString(),
            'date' => $this->timestamp->toDateString(),
            'time' => $this->timestamp->toTimeString(),
            'status' => $this->status,
            'status_label' => $this->status === 0 ? 'Check In' : ($this->status === 1 ? 'Check Out' : 'Other'),
            'device_sn' => $this->device_sn,
        ];
    }
}
