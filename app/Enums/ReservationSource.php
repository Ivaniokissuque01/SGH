<?php

namespace App\Enums;

enum ReservationSource: string
{
    case Reception = 'reception';
    case Phone = 'phone';
    case Email = 'email';
    case Website = 'website';
    case Agency = 'agency';

    public function label(): string
    {
        return match ($this) {
            self::Reception => 'Recepção',
            self::Phone => 'Telefone',
            self::Email => 'E-mail',
            self::Website => 'Website',
            self::Agency => 'Agência',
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
