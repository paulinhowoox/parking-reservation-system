<?php

namespace App\Data;

use Carbon\Carbon;

class UpdateParkingLotData
{
    public function __construct(
        public ?string $name = null,
        public ?string $address = null,
        public ?string $phone = null,
        public ?string $mobile = null,
        public ?Carbon $opensAt = null,
        public ?Carbon $closesAt = null,
        public ?int $totalSpots = null,
        public ?int $open24h = 0,
        public ?float $pricePerHour = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            address: $data['address'] ?? null,
            phone: $data['phone'] ?? null,
            mobile: $data['mobile'] ?? null,
            opensAt: isset($data['opens_at']) ? Carbon::parse($data['opens_at']) : null,
            closesAt: isset($data['closes_at']) ? Carbon::parse($data['closes_at']) : null,
            open24h: $data['open_24h'] ?? 0,
            totalSpots: $data['total_spots'] ?? null,
            pricePerHour: $data['price_per_hour'] ?? null,
        );
    }
}
