<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case PENDING = 'pending';
    case RESERVED = 'reserved';
    case AWAITING_PAYMENT = 'awaiting_payment';
    case CANCELLED = 'cancelled';
    case EXPIRED = 'expired';

    public function blocksSpot(): bool
    {
        return match ($this) {
            self::PENDING,
            self::RESERVED,
            self::AWAITING_PAYMENT => true,
            default => false
        };
    }

    public function label(): string
    {
        return match($this) {
            self::PENDING   => 'Pendente',
            self::RESERVED  => 'Reservada',
            self::AWAITING_PAYMENT => 'Aguardando pagamento',
            self::CANCELLED => 'Cancelada',
            self::EXPIRED => 'Expirada'
        };
    }

    public function isActive(): bool
    {
        return match ($this) {
            self::PENDING,
            self::RESERVED,
            self::AWAITING_PAYMENT => true,
            self::CANCELLED => false
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
