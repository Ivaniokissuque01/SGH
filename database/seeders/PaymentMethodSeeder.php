<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentMethods = [
            ['name' => 'Numerário', 'active' => true],
            ['name' => 'Multicaixa (TPA)', 'active' => true],
            ['name' => 'Multicaixa Express', 'active' => true],
            ['name' => 'Transferência Bancária', 'active' => true],
        ];

        foreach ($paymentMethods as $paymentMethod) {
            PaymentMethod::query()->firstOrCreate(
                ['name' => $paymentMethod['name']],
                ['active' => $paymentMethod['active']],
            );
        }
    }
}
