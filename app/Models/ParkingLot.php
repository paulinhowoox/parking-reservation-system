<?php

namespace App\Models;

use App\Enums\ParkingLotStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParkingLot extends Model
{
    use SoftDeletes;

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
        'opens_at' => 'datetime',
        'closes_at' => 'datetime',
        'open_24h' => 'boolean',
        'price_per_hour' => 'decimal:2',
        'status' => ParkingLotStatus::class,
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('status', ParkingLotStatus::ACTIVE);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getIsOpenAttribute(): bool
    {
        return $this->isOpen();
    }

    /*
    |--------------------------------------------------------------------------
    | DOMAIN LOGIC
    |--------------------------------------------------------------------------
    */

    public function hasValidSchedule(): bool
    {
        return !is_null($this->opens_at) && !is_null($this->closes_at);
    }

    public function isOpen(): bool
    {
        if ($this->open_24h) {
            return true;
        }

        $now = now()->format('H:i:s');

        return $this->isTimeWithinRange($now);
    }

    public function isOpenBetween(Carbon $start, Carbon $end): bool
    {
        // 🔥 PRIMEIRO ISSO
        if ($this->open_24h) {
            return true;
        }

        // 🔒 DEPOIS valida horário
        if (!$this->opens_at || !$this->closes_at) {
            return false;
        }

        $opens = $this->opens_at->format('H:i:s');
        $closes = $this->closes_at->format('H:i:s');

        $startTime = $start->format('H:i:s');
        $endTime = $end->format('H:i:s');

        // normal
        if ($opens <= $closes) {
            return $startTime >= $opens && $endTime <= $closes;
        }

        // overnight
        return $startTime >= $opens || $endTime <= $closes;
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS (CORE DA LÓGICA)
    |--------------------------------------------------------------------------
    */

    protected function isTimeWithinRange(string $time): bool
    {
        if (!$this->opens_at || !$this->closes_at) {
            return false;
        }

        $opens = $this->opens_at instanceof Carbon
            ? $this->opens_at->format('H:i:s')
            : Carbon::parse($this->opens_at)->format('H:i:s');

        $closes = $this->closes_at instanceof Carbon
            ? $this->closes_at->format('H:i:s')
            : Carbon::parse($this->closes_at)->format('H:i:s');

        // normal
        if ($opens <= $closes) {
            return $time >= $opens && $time <= $closes;
        }

        // overnight
        return $time >= $opens || $time <= $closes;
    }
}
