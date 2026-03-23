<?php

namespace App\Enums;

enum ParkingLotStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case MAINTENANCE = 'maintenance';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE   => 'Funcionando',
            self::INACTIVE  => 'Removido',
            self::MAINTENANCE => 'Temporariamente Fechado',
            default => 'Funcionando'
        };
    }
}
