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
                'description' => 'Acesso total à gestão do sistema, configurações e relatórios.',
            ],
            [
                'name' => 'Gerente',
                'description' => 'Supervisão operacional, acompanhamento de reservas, pagamentos e relatórios.',
            ],
            [
                'name' => 'Recepcionista',
                'description' => 'Gestão de hóspedes, reservas, entradas, saídas e pagamentos na recepção.',
            ],
            [
                'name' => 'Governança',
                'description' => 'Acompanhamento do estado de limpeza e manutenção dos quartos.',
            ],
        ];

        foreach ($profiles as $profile) {
            Profile::query()->firstOrCreate(
                ['name' => $profile['name']],
                ['description' => $profile['description']],
            );
        }
    }
}
