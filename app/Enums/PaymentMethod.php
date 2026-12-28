<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cash = 'cash';
    case Tpa = 'tpa';
    case MulticaixaExpress = 'multicaixa_express';
    case BankTransfer = 'bank_transfer';

    public function label(): string
    {
        return match ($this) {
            self::Cash => 'Numerário',
            self::Tpa => 'Multicaixa (TPA)',
            self::MulticaixaExpress => 'Multicaixa Express',
            self::BankTransfer => 'Transferência Bancária',
        };
    }

    public function requiresReference(): bool
    {
        return match ($this) {
            self::Cash => false,
            self::Tpa, self::MulticaixaExpress, self::BankTransfer => true,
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
