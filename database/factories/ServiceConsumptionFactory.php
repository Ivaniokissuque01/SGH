<?php

namespace Database\Factories;

use App\Models\Reservation;
use App\Models\Service;
use App\Models\ServiceConsumption;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceConsumption>
 */
class ServiceConsumptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reservation_id' => Reservation::factory(),
            'service_id' => Service::factory(),
            'quantity' => fake()->numberBetween(1, 5),
            'unit_price' => fake()->randomFloat(2, 1000, 100000),
            'consumed_at' => now(),
        ];
    }
}
