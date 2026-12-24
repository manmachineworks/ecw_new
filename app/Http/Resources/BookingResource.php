<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'booking_number' => $this->booking_number,
            'status' => $this->status,
            'amount' => $this->amount,
            'booking_date' => $this->booking_date?->format('Y-m-d'),
            'booking_time' => $this->booking_time,
            'branch' => $this->branch?->only(['id', 'name', 'city', 'state']),
            'service' => $this->service?->only(['id', 'name', 'price']),
            'customer' => $this->customer ? [
                'id' => $this->customer->id,
                'name' => $this->customer->name,
                'phone' => $this->customer->phone,
                'email' => $this->customer->email,
            ] : null,
            'assigned_to' => $this->assignedTo?->only(['id', 'name', 'email', 'role']),
            'location' => [
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'address' => $this->location_address,
            ],
            'notes_count' => $this->whenCounted('notes', $this->notes_count),
            'images_count' => $this->whenCounted('images', $this->images_count),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
