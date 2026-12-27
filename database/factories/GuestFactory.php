<?php

namespace Database\Factories;

use App\Enums\DocumentType;
use App\Enums\EntityStatus;
use App\Enums\GuestType;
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
            'type' => GuestType::Individual,
            'name' => fake()->name(),
            'company_name' => null,
            'tax_id' => null,
            'document_type' => fake()->randomElement(DocumentType::cases()),
            'document_number' => strtoupper(fake()->unique()->bothify('#########LA###')),
            'phone' => fake()->numerify('+244 9## ### ###'),
            'email' => fake()->unique()->safeEmail(),
            'birth_date' => fake()->dateTimeBetween('-70 years', '-18 years')->format('Y-m-d'),
            'nationality' => fake()->randomElement(['Angolana', 'Portuguesa', 'Moçambicana', 'Cabo-verdiana', 'Brasileira']),
            'address' => fake()->optional()->address(),
            'status' => EntityStatus::Active,
            'notes' => null,
        ];
    }

    public function corporate(): static
    {
        return $this->state(fn (): array => [
            'type' => GuestType::Corporate,
            'company_name' => fake()->company(),
            'tax_id' => fake()->numerify('54########'),
            'document_type' => null,
            'document_number' => null,
            'birth_date' => null,
        ]);
    }
}
