<?php

namespace Database\Factories;

use App\Models\Guest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Guest>
 */
class GuestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'document_type' => fake()->randomElement(Guest::DOCUMENT_TYPES),
            'document_number' => strtoupper(fake()->unique()->bothify('#########LA###')),
            'phone' => fake()->numerify('+244 9## ### ###'),
            'email' => fake()->unique()->safeEmail(),
            'birth_date' => fake()->dateTimeBetween('-70 years', '-18 years')->format('Y-m-d'),
            'nationality' => fake()->randomElement(['Angolana', 'Portuguesa', 'Moçambicana', 'Cabo-verdiana', 'Brasileira']),
        ];
    }
}
