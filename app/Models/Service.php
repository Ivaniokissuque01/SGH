<?php

namespace App\Models;

use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Representa um serviço adicional do catálogo do hotel
 * (ex.: restaurante, pequeno-almoço, spa, transfer, lavandaria).
 */
#[Fillable([
    'name',
    'category',
    'unit_price',
    'is_taxable',
    'active',
    'description',
])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    /**
     * Gera automaticamente o código sequencial do serviço (SRV-001) após inserção.
     * Usa saveQuietly() para não disparar eventos Eloquent em loop.
     */
    protected static function booted(): void
    {
        static::created(function (Service $service): void {
            if ($service->service_code === null) {
                $service->forceFill([
                    'service_code' => sprintf('SRV-%03d', $service->getKey()),
                ])->saveQuietly();
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'is_taxable' => 'boolean',
            'active' => 'boolean',
        ];
    }

    /**
     * Todos os consumos já lançados com base neste serviço.
     */
    public function consumptions(): HasMany
    {
        return $this->hasMany(Consumption::class);
    }

    public function serviceConsumptions(): HasMany
    {
        return $this->hasMany(ServiceConsumption::class);
    }
}
