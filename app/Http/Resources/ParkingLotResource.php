<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParkingLotResource extends JsonResource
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
            'address' => $this->address,
            'phone' => $this->phone,
            'total_spots' => $this->total_spots,
            'opens_at' => $this->opens_at,
            'closes_at' => $this->closes_at,
            'open_24h' => $this->open_24h,
            'is_open' => $this->is_open
        ];
    }
}
