<?php

namespace App\Enums;

enum RoomStatus: string
{
    case Available = 'Disponível';
    case Occupied = 'Ocupado';
    case Reserved = 'Reservado';
    case Cleaning = 'Em limpeza';
    case Maintenance = 'Em manutenção';
    case Inactive = 'Inactivo';

    public function label(): string
    {
        return $this->value;
    }

    public function badgeStyle(): string
    {
        return match ($this) {
            self::Available => 'background-color: #198754;',
            self::Occupied => 'background-color: #dc3545;',
            self::Reserved => 'background-color: #0d6efd;',
            self::Cleaning => 'background-color: #ffc107; color: #212529;',
            self::Maintenance => 'background-color: #fd7e14;',
            self::Inactive => 'background-color: #6c757d;',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
