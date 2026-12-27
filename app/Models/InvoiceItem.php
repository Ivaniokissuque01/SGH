<?php

namespace App\Models;

use App\Enums\InvoiceItemType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Linha congelada de uma factura (diária de quarto, serviço/consumo, desconto ou ajuste).
 * Permite reemitir a factura em PDF fiel ao momento da emissão.
 */
#[Fillable([
    'invoice_id',
    'item_type',
    'description',
    'quantity',
    'unit_price',
    'tax_rate',
    'tax_amount',
    'total_amount',
])]
class InvoiceItem extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'item_type' => InvoiceItemType::class,
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
