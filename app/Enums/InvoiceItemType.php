<?php

namespace App\Enums;

/**
 * Tipos de linha possíveis numa factura emitida (invoice_items).
 */
enum InvoiceItemType: string
{
    case Room = 'room';
    case Consumption = 'consumption';
    case Discount = 'discount';
    case Adjustment = 'adjustment';

    public function label(): string
    {
        return match ($this) {
            self::Room => 'Diária de Quarto',
            self::Consumption => 'Serviço / Consumo',
            self::Discount => 'Desconto',
            self::Adjustment => 'Ajuste',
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
