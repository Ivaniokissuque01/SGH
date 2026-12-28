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
            ['name' => 'Numerário', 'code' => 'cash', 'requires_reference' => false, 'active' => true],
            ['name' => 'Multicaixa (TPA)', 'code' => 'tpa', 'requires_reference' => true, 'active' => true],
            ['name' => 'Multicaixa Express', 'code' => 'multicaixa_express', 'requires_reference' => true, 'active' => true],
            ['name' => 'Transferência Bancária', 'code' => 'bank_transfer', 'requires_reference' => true, 'active' => true],
        ];

        foreach ($paymentMethods as $paymentMethod) {
            PaymentMethod::query()->firstOrCreate(
                ['name' => $paymentMethod['name']],
                [
                    'code' => $paymentMethod['code'],
                    'requires_reference' => $paymentMethod['requires_reference'],
                    'active' => $paymentMethod['active'],
                ],
            );
        }
    }
}
