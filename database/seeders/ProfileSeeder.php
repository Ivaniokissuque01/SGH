<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profiles = [
            [
                'name' => 'Administrador',
                'slug' => 'administrador',
                'description' => 'Acesso total à gestão do sistema, configurações e relatórios.',
                'is_system' => true,
            ],
            [
                'name' => 'Gerente',
                'slug' => 'gerente',
                'description' => 'Supervisão operacional, acompanhamento de reservas, pagamentos e relatórios.',
                'is_system' => true,
            ],
            [
                'name' => 'Recepcionista',
                'slug' => 'recepcionista',
                'description' => 'Gestão de hóspedes, reservas, entradas, saídas e pagamentos na recepção.',
                'is_system' => true,
            ],
            [
                'name' => 'Governança',
                'slug' => 'governanca',
                'description' => 'Acompanhamento do estado de limpeza e manutenção dos quartos.',
                'is_system' => true,
            ],
        ];

        foreach ($profiles as $profile) {
            Profile::query()->firstOrCreate(
                ['name' => $profile['name']],
                [
                    'slug' => $profile['slug'],
                    'description' => $profile['description'],
                    'is_system' => $profile['is_system'],
                ],
            );
        }
    }
}
