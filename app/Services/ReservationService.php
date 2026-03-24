<?php

namespace App\Services;

use App\Data\{AvailabilityData, ReservationData};
use App\Enums\ReservationStatus;
use App\Exceptions\InvalidReservationTimeException;
use App\Models\{ParkingLot, ParkingLotAvailability, Reservation};
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class ReservationService
{
    public function reservation(ParkingLot $parkingLot, ReservationData $data): Reservation
    {
        return DB::transaction(function () use ($parkingLot, $data) {

            // ⛔ valida tempo
            if ($data->startTime->lt(now()->addMinutes(15))) {
                throw new InvalidReservationTimeException(
                    'Reservations must be made at least 15 minutes in advance.'
                );
            }

            // 🔒 lock no estacionamento
            $lot = ParkingLot::lockForUpdate()->find($parkingLot->id);

            // 🔒 lock nas reservas conflitantes
            $this->lockConflictingReservations($lot, $data);

            // 🔒 regra de domínio (carro/usuário)
            $this->ensureNoTimeConflict($data);

            // 🔒 revalida disponibilidade (AGORA É SEGURO)
            if (!$this->hasAvailability($lot, $data->startTime, $data->endTime)) {
                throw new Exception('No spots available');
            }

            // ✅ cria reserva
            return $this->createReservation($lot, $data);
        }, 3);
    }

    public function confirmReservation(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {

            // 🔥 validação aqui
            $this->ensureReservationIsValid($reservation);

            $reservation->update([
                'status' => ReservationStatus::RESERVED,
                'expires_at' => null
            ]);

            return $reservation;
        });
    }

    public function availability(AvailabilityData $data)
    {
        $query = ParkingLot::query();

        $start = $data->startTime;
        $end = $data->endTime;

        if (!is_null($data->active)) {
            $query->where('status', $data->active ? 'active' : 'inactive');
        }

        $lots = $query->withCount([
            'reservations as reserved_count' => function ($q) use ($start, $end) {
                $q->whereIn(
                    'status',
                    collect(ReservationStatus::cases())
                        ->filter(fn($status) => $status->blocksSpot())
                        ->map(fn($status) => $status->value)
                )->overlapping($start, $end);
            }
        ])->get();

        return $lots->map(function ($lot) use ($start, $end) {

            if (!$lot->open_24h && !$lot->hasValidSchedule()) {
                return null;
            }

            if (!$lot->isOpenBetween($start, $end)) {
                return null;
            }

            $available = max(0, $lot->total_spots - $lot->reserved_count);

            if ($available <= 0) {
                return null;
            }

            return [
                'id' => $lot->id,
                'name' => $lot->name,
                'available_spots' => $available,
                'reserved_count' => $lot->reserved_count,
                'is_open' => $lot->isOpen()
            ];
        })
            ->filter()
            ->sortByDesc('reserved_count')
            ->values();
    }

    protected function createReservation(ParkingLot $lot, ReservationData $data): Reservation
    {
        return Reservation::create([
            'user_id' => $data->userId,
            'car_id' => $data->carId,
            'parking_lot_id' => $lot->id,
            'start_time' => $data->startTime,
            'end_time' => $data->endTime,
            'status' => ReservationStatus::PENDING,
            'expires_at' => now()->addMinutes(10),
            'total_price' => $this->calculatePrice(
                $lot,
                $data->startTime,
                $data->endTime
            )
        ]);
    }

    protected function hasAvailability(ParkingLot $lot, Carbon $start, Carbon $end): bool
    {
        if (!$lot->isOpen()) {
            throw new Exception($lot->name . ' is closed');
        }

        $reserved = Reservation::where('parking_lot_id', $lot->id)
            ->where('status', ReservationStatus::PENDING)
            ->where(function ($q) {
                $q->active();
            })
            ->overlapping($start, $end)
            ->count();

        return $reserved < $lot->total_spots;
    }

    protected function availableSpots(ParkingLot $lot, Carbon $start, Carbon $end): int
    {
        if (!$lot->isOpen()) {
            throw new Exception($lot->name . ' is closed');
        }

        $reserved = ParkingLotAvailability::where('parking_lot_id', $lot->id)
            ->whereBetween('time_slot', [$start, $end])
            ->min('available_spots');

        return $lot->total_spots - $reserved;
    }

    protected function ensureNoTimeConflict(ReservationData $data): void
    {
        $conflictingReservations = Reservation::where(function ($q) use ($data) {
            $q->where('user_id', $data->userId)
                ->orWhere('car_id', $data->carId);
        })
            ->whereIn('status', [
                ReservationStatus::PENDING,
                ReservationStatus::RESERVED,
                ReservationStatus::AWAITING_PAYMENT
            ])
            ->where(function ($q) {
                $q->active();
            })
            ->overlapping($data->startTime, $data->endTime)
            ->lockForUpdate() // 🔥 aqui sim
            ->get();

        if ($conflictingReservations->isNotEmpty()) {
            throw new Exception('There is already an active reservation for this user or car in this time.');
        }
    }

    protected function lockConflictingReservations(
        ParkingLot $lot,
        ReservationData $data
    ): void {
        Reservation::where('parking_lot_id', $lot->id)
            ->whereIn('status', [
                ReservationStatus::RESERVED,
                ReservationStatus::AWAITING_PAYMENT
            ])
            ->overlapping($data->startTime, $data->endTime)
            ->lockForUpdate()
            ->get();
    }

    protected function ensureReservationIsValid(Reservation $reservation): void
    {
        if ($reservation->isExpired()) {
            throw new Exception('Reservation expired');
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

    protected function ensureCarHasNoTimeConflict(ReservationData $data): void
    {
        $hasConflict = Reservation::where('car_id', $data->carId)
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
            throw new Exception('This car already has a reservation during this time.');
        }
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
}
