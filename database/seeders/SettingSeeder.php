<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaults = [
            ['key' => 'hotel.name', 'value' => 'Hotel Miradouro', 'group' => 'hotel', 'type' => 'string'],
            ['key' => 'hotel.tax_id', 'value' => '5417089241', 'group' => 'hotel', 'type' => 'string'],
            ['key' => 'hotel.address', 'value' => 'Avenida 4 de Fevereiro, Marginal de Luanda, Angola', 'group' => 'hotel', 'type' => 'string'],
            ['key' => 'hotel.phone', 'value' => '+244 222 000 000', 'group' => 'hotel', 'type' => 'string'],
            ['key' => 'hotel.email', 'value' => 'recepcao@hotelmiradouro.ao', 'group' => 'hotel', 'type' => 'string'],
            ['key' => 'hotel.currency', 'value' => 'AOA', 'group' => 'finance', 'type' => 'string'],
            ['key' => 'finance.tax_rate', 'value' => '14', 'group' => 'finance', 'type' => 'decimal'],
            ['key' => 'operations.check_in_time', 'value' => '14:00', 'group' => 'operations', 'type' => 'string'],
            ['key' => 'operations.check_out_time', 'value' => '12:00', 'group' => 'operations', 'type' => 'string'],
        ];

        foreach ($defaults as $setting) {
            Setting::query()->firstOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'group' => $setting['group'],
                    'type' => $setting['type'],
                ],
            );
        }
    }
}
