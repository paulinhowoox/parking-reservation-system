<?php

namespace App\Data;

use Carbon\Carbon;

class ParkingLotData
{
    public function __construct(
        public string $name,
        public string $address,
        public string $phone,
        public string $mobile,
        public ?Carbon $opensAt,
        public ?Carbon $closesAt,
        public int $totalSpots,
        public int $open24h,
        public float $pricePerHour
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            address: $data['address'],
            phone: $data['phone'],
            mobile: $data['mobile'],
            opensAt: isset($data['opens_at']) ? Carbon::parse($data['opens_at']) : null,
            closesAt: isset($data['closes_at']) ? Carbon::parse($data['closes_at']) : null,
            open24h: $data['open_24h'],
            totalSpots: $data['total_spots'],
            pricePerHour: $data['price_per_hour'],
        );
    }
}
