<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Seeder;

class FeatureSeeder extends Seeder
{
    /**
     * Popula as comodidades base normalizadas para tipos de quarto.
     */
    public function run(): void
    {
        $features = [
            ['name' => 'Ar condicionado', 'icon' => 'snowflake'],
            ['name' => 'Wi-Fi', 'icon' => 'wifi'],
            ['name' => 'Televisão', 'icon' => 'tv'],
            ['name' => 'Varanda', 'icon' => 'sun'],
            ['name' => 'Minibar', 'icon' => 'coffee'],
            ['name' => 'Cofre', 'icon' => 'lock'],
            ['name' => 'Vista Baía', 'icon' => 'waves'],
            ['name' => 'Banheira', 'icon' => 'bath'],
        ];

        foreach ($features as $feature) {
            Feature::query()->firstOrCreate(
                ['name' => $feature['name']],
                ['icon' => $feature['icon']],
            );
        }
    }
}
