<?php

namespace App\Models;

<<<<<<< HEAD
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Representa um serviço adicional do catálogo do hotel
 * (ex.: restaurante, pequeno-almoço, spa, transfer, lavandaria).
 */
=======
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

>>>>>>> 42bcb412844b9343fbd974fa383b0d1f0bc42935
#[Fillable([
    'name',
    'category',
    'unit_price',
<<<<<<< HEAD
    'is_taxable',
    'active',
    'description',
])]
class Service extends Model
{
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
=======
    'active',
])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;
>>>>>>> 42bcb412844b9343fbd974fa383b0d1f0bc42935

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
<<<<<<< HEAD
            'is_taxable' => 'boolean',
=======
>>>>>>> 42bcb412844b9343fbd974fa383b0d1f0bc42935
            'active' => 'boolean',
        ];
    }

<<<<<<< HEAD
    /**
     * Todos os consumos já lançados com base neste serviço.
     */
    public function consumptions(): HasMany
    {
        return $this->hasMany(Consumption::class);
=======
    public function serviceConsumptions(): HasMany
    {
        return $this->hasMany(ServiceConsumption::class);
>>>>>>> 42bcb412844b9343fbd974fa383b0d1f0bc42935
    }
}
