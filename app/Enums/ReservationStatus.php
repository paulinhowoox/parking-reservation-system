<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case PENDING = 'pending';
    case RESERVED = 'reserved';
    case AWAITING_PAYMENT = 'awaiting_payment';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::PENDING   => 'Pendente',
            self::RESERVED  => 'Reservado',
            self::AWAITING_PAYMENT => 'Aguardando pagamento',
            self::CANCELLED => 'Cancelado'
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
