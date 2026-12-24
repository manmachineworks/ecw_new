<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'tag' => $this->tag,
            'vehicle_type' => $this->vehicle_type,
            'vehicle_make' => $this->vehicle_make,
            'vehicle_model' => $this->vehicle_model,
            'vehicle_registration' => $this->vehicle_registration,
            'branch' => $this->branch?->only(['id', 'name']),
            'bookings_count' => $this->whenCounted('bookings', $this->bookings_count),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
