<?php

namespace App\Enums;

enum HousekeepingTaskType: string
{
    case CheckoutCleaning = 'checkout_cleaning';
    case DailyCleaning = 'daily_cleaning';
    case DeepCleaning = 'deep_cleaning';
    case Inspection = 'inspection';

    public function label(): string
    {
        return match ($this) {
            self::CheckoutCleaning => 'Limpeza Pós-Check-out',
            self::DailyCleaning => 'Limpeza Diária',
            self::DeepCleaning => 'Limpeza Profunda',
            self::Inspection => 'Vistoria',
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
