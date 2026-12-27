<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'profile_id' => null,
            'employee_id' => null,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Atribui o perfil Administrador (substitui a antiga coluna booleana is_admin).
     */
    public function admin(): static
    {
        return $this->state(function (): array {
            $profile = Profile::query()->firstOrCreate(
                ['slug' => 'administrador'],
                [
                    'name' => 'Administrador',
                    'description' => 'Acesso total à gestão do sistema, configurações e relatórios.',
                    'is_system' => true,
                ],
            );

            return [
                'profile_id' => $profile->id,
            ];
        });
    }
}
