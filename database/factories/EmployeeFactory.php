<?php

namespace Database\Factories;

use App\Enums\EntityStatus;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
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
            'role_title' => fake()->randomElement(['Recepcionista', 'Governanta', 'Técnico de Manutenção', 'Gerente Operacional']),
            'phone' => fake()->numerify('+244 9## ### ###'),
            'admission_date' => fake()->dateTimeBetween('-5 years', 'now')->format('Y-m-d'),
            'status' => EntityStatus::Active,
            'image' => null,
        ];
    }
}
