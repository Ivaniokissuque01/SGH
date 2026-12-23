<?php

namespace Database\Factories;

use App\Models\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RoomType>
 */
class RoomTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'description' => fake()->optional()->sentence(),
            'capacity' => fake()->numberBetween(1, 6),
            'price_per_night' => fake()->randomFloat(2, 10000, 100000),
            'features' => fake()->optional()->words(4, true),
            'image' => null,
            'status' => true,
        ];
    }
}
