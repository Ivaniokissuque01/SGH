<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['name' => 'Restaurante Miradouro (Jantar Executivo)', 'category' => 'Restauração', 'unit_price' => 38000, 'is_taxable' => true, 'active' => true],
            ['name' => 'Pequeno-almoço Executivo', 'category' => 'Restauração', 'unit_price' => 25000, 'is_taxable' => true, 'active' => true],
            ['name' => 'Transfer Aeroporto 4 de Fevereiro', 'category' => 'Transporte', 'unit_price' => 35000, 'is_taxable' => true, 'active' => true],
            ['name' => 'Spa & Massagem Relaxante', 'category' => 'Bem-estar', 'unit_price' => 55000, 'is_taxable' => true, 'active' => true],
            ['name' => 'Lavandaria & Engomadoria Express', 'category' => 'Governança', 'unit_price' => 18500, 'is_taxable' => true, 'active' => true],
        ];

        foreach ($services as $service) {
            Service::query()->firstOrCreate(
                ['name' => $service['name']],
                $service,
            );
        }
    }
}
