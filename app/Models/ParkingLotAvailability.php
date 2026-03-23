<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParkingLotAvailability extends Model
{
    protected $fillable = ['parking_lot_id', 'time_slot', 'available_spots'];
}
