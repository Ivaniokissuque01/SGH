<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'room_number' => fake()->unique()->numerify('###'),
            'room_type' => fake()->randomElement(['Standard', 'Deluxe', 'Suite']),
            'floor' => fake()->numberBetween(0, 10),
            'capacity' => fake()->numberBetween(1, 4),
            'price_per_night' => fake()->randomFloat(2, 10000, 100000),
            'status' => Room::STATUS_AVAILABLE,
            'image' => null,
            'description' => fake()->optional()->sentence(),
        ];
    }
}
