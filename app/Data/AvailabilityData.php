<?php

namespace App\Data;

use Carbon\Carbon;
use InvalidArgumentException;

class AvailabilityData
{
    public function __construct(
        public readonly Carbon $startTime,
        public readonly Carbon $endTime,
        public readonly ?bool $active = null,
        public readonly ?bool $openNow = null
    ) {
        if ($this->endTime->lte($this->startTime)) {
            throw new InvalidArgumentException('End time must be after start time');
        }
    }

    public static function fromArray(array $data): self
    {
        return new self(
            startTime: Carbon::parse($data['start']),
            endTime: Carbon::parse($data['end']),
            active: $data['active'] ?? null,
            openNow: $data['open_now'] ?? null,
        );
    }
}
