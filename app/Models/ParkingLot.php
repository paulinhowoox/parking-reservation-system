<?php

namespace App\Models;

use App\Enums\ParkingLotStatus;
use Illuminate\Database\Eloquent\Model;

class ParkingLot extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'mobile',
        'total_spots',
        'price_per_hour',
        'opens_at',
        'closes_at',
        'open_24h',
        'status',
        'latitude',
        'longitude'
    ];

    protected $appends = ['is_open'];

    protected $casts = [
        'price_per_hour' => 'decimal:2',
        'status' =>ParkingLotStatus::class
    ];

    public function scopeOpenNow($query)
    {
        return $query->where('status', 'active');
    }

    public function getIsOpenAttribute(): bool
    {
        if ($this->open_24h) {
            return 1;
        }

        $now = now()->format('H:i:s');

        return $now >= $this->opens_at && $now <= $this->closes_at;
    }

    public function isOpen(): bool
    {
        if ($this->open_24h) {
            return 1;
        }

        $now = now()->format('H:i:s');

        if ($this->opens_at <= $this->closes_at) {
            return $now >= $this->opens_at && $now <= $this->closes_at;
        }

        return $now >= $this->opens_at || $now <= $this->closes_at;
    }
}
