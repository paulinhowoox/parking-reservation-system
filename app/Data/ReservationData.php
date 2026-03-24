<?php

namespace App\Data;

use App\Enums\ReservationStatus;
use Carbon\Carbon;

class ReservationData
{
    public function __construct(
        public int $userId,
        public int $carId,
        public Carbon $startTime,
        public Carbon $endTime,
        // public Carbon $expiresAt,
        public ReservationStatus $status
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            userId: $data['user_id'],
            carId: $data['car_id'],
            startTime: Carbon::parse($data['start_time']),
            endTime: Carbon::parse($data['end_time']),
            // expiresAt: Carbon::parse($data['expires_at']),
            status: ReservationStatus::PENDING
        );
    }

    public function durationInHours(): int
    {
        return $this->startTime->diffInHours($this->endTime);
    }
}
