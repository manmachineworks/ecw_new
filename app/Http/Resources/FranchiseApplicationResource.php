<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FranchiseApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'city' => $this->city,
            'state' => $this->state,
            'investment_range' => $this->investment_range,
            'shop_size' => $this->shop_size,
            'status' => $this->status,
            'lead_score' => $this->lead_score,
            'assigned_manager' => $this->assignedManager?->only(['id', 'name', 'email']),
            'branch' => $this->branch?->only(['id', 'name']),
            'location' => [
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'address' => $this->location_address,
            ],
            'submitted_at' => $this->submitted_at?->toDateTimeString(),
        ];
    }
}
