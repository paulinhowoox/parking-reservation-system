<?php

namespace App\Services;

use App\Data\ReservationData;
use App\Enums\ReservationStatus;
use App\Exceptions\InvalidReservationTimeException;
use App\Models\ParkingLot;
use App\Models\ParkingLotAvailability;
use App\Models\Reservation;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class ReservationService
{
    public function reservation(ParkingLot $parkingLot, ReservationData $data): Reservation
    {

        return DB::transaction(function () use ($parkingLot, $data) {

            if ($data->startTime->lt(now()->addMinutes(15))) {
                throw new InvalidReservationTimeException(
                    'Reservations must be made at least 15 minutes in advance.'
                );
            }

            $lot = ParkingLot::lockForUpdate()->find($parkingLot->id);

            if (!$this->hasAvailability($lot, $data->startTime, $data->endTime)) {
                throw new Exception('No spots available');
            }

            $this->ensureUserHasNoTimeConflict($data);

            return $this->createReservation($lot, $data);
        });
    }

    protected function createReservation(ParkingLot $lot, ReservationData $data): Reservation
    {
        return Reservation::create([
            'user_id' => $data->userId,
            'car_id' => $data->carId,
            'parking_lot_id' => $lot->id,
            'start_time' => $data->startTime,
            'end_time' => $data->endTime,
            'status' => ReservationStatus::RESERVED,
            'total_price' => $this->calculatePrice(
                $lot,
                $data->startTime,
                $data->endTime
            )
        ]);
    }

    protected function hasAvailability(ParkingLot $lot, Carbon $start, Carbon $end): bool
    {
        // if (!$lot->isOpen()) {
        //     throw new Exception($lot->name . ' is closed');
        // }

        $reserved = Reservation::where('parking_lot_id', $lot->id)
            ->where('status', ReservationStatus::RESERVED)
            ->overlapping($start, $end)
            ->count();

        return $reserved < $lot->total_spots;
    }

    protected function availableSpots(ParkingLot $lot, Carbon $start, Carbon $end): int
    {
        // $reserved = Reservation::where('parking_lot_id', $lot->id)
        //     ->where('status', ReservationStatus::RESERVED)
        //     ->overlapping($start, $end)
        //     ->count();
        if (!$lot->isOpen()) {
            throw new Exception($lot->name . ' is closed');
        }

        $reserved = ParkingLotAvailability::where('parking_lot_id', $lot->id)
            ->whereBetween('time_slot', [$start, $end])
            ->min('available_spots');

        return $lot->total_spots - $reserved;
    }

    protected function ensureUserHasNoTimeConflict(ReservationData $data): void
    {
        $hasConflict = Reservation::where('user_id', $data->userId)
            ->whereIn('status', [
                ReservationStatus::PENDING,
                ReservationStatus::RESERVED,
                ReservationStatus::AWAITING_PAYMENT
            ])
            ->where(function ($query) use ($data) {
                $query->where('start_time', '<', $data->endTime)
                    ->where('end_time', '>', $data->startTime);
            })
            ->exists();

        if ($hasConflict) {
            throw new Exception('You already have a reservation during this time.');
        }
    }

    protected function calculatePrice(ParkingLot $lot, Carbon $start, Carbon $end)
    {
        $hours = $start->diffInHours($end);

        $multiplier = 1;

        if ($start->hour >= 18) {
            $multiplier = 1.3;
        }

        if ($start->hour < 7) {
            $multiplier = 0.8;
        }

        return $hours * $lot->price_per_hour * $multiplier;
    }
}
