<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservation extends Model
{
    protected $fillable = ['user_id', 'car_id', 'parking_lot_id', 'start_time', 'end_time', 'status', 'total_price'];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'status' => ReservationStatus::class
    ];

    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function parkings(): HasMany
    {
        return $this->hasMany(ParkingLot::class);
    }

    public function scopeOverlapping($query, $start, $end)
    {
        return $query
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start);
    }
}
