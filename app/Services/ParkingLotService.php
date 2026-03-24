<?php

namespace App\Services;

use App\Data\ParkingLotData;
use App\Data\UpdateParkingLotData;
use App\Enums\ParkingLotStatus;
use App\Enums\ReservationStatus;
use App\Models\ParkingLot;
use Exception;

class ParkingLotService
{
    public function create(ParkingLotData $data): ParkingLot
    {
        return ParkingLot::create([
            'name' => $data->name,
            'address' => $data->address,
            'phone' => $data->phone,
            'mobile' => $data->mobile,
            'opens_at' => $data->opensAt,
            'closes_at' => $data->closesAt,
            'open_24h' => $data->open24h,
            'total_spots' => $data->totalSpots,
            'price_per_hour' => $data->pricePerHour,
            'status' => ParkingLotStatus::ACTIVE
        ]);
    }

    public function update(ParkingLot $parking, UpdateParkingLotData $data): ParkingLot
    {
        $parking->update(array_filter([
            'name' => $data->name,
            'address' => $data->address,
            'phone' => $data->phone,
            'mobile' => $data->mobile,
            'opens_at' => $data->opensAt,
            'closes_at' => $data->closesAt,
            'open_24h' => $data->open24h,
            'total_spots' => $data->totalSpots,
            'price_per_hour' => $data->pricePerHour
        ], fn($value) => !is_null($value)));

        return $parking->refresh();
    }

    public function delete(ParkingLot $parking): void
    {
        $hasActiveReservations = $parking->reservations()
            ->whereIn('status', [
                ReservationStatus::PENDING,
                ReservationStatus::RESERVED,
                ReservationStatus::AWAITING_PAYMENT
            ])
            ->where(function ($q) {
                $q->active();
            })
            ->exists();

        if ($hasActiveReservations) {
            throw new Exception('Cannot delete parking lot with active reservations.');
        }

        $parking->delete();
    }
}
