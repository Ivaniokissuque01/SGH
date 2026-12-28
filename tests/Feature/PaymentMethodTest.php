<?php

use App\Models\PaymentMethod;
use Database\Seeders\PaymentMethodSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('payment methods can be created with code and requires_reference flag', function () {
    authenticateAsAdmin($this);

    $this->post(route('admin.payment-methods.store'), [
        'name' => 'Multicaixa Express',
        'code' => 'multicaixa_express',
        'requires_reference' => '1',
        'active' => '1',
    ])
        ->assertRedirect(route('admin.payment-methods.index'))
        ->assertSessionHas('success', 'Método de pagamento cadastrado com sucesso.');

    $method = PaymentMethod::query()->firstOrFail();

    expect($method->code)->toBe('multicaixa_express')
        ->and($method->requires_reference)->toBeTrue()
        ->and($method->active)->toBeTrue();
});

test('payment method seeder is idempotent and report downloads valid PDF', function () {
    authenticateAsAdmin($this);

    $this->seed(PaymentMethodSeeder::class);
    $this->seed(PaymentMethodSeeder::class);

    expect(PaymentMethod::query()->where('code', 'cash')->count())->toBe(1);
    $this->assertDatabaseHas('payment_methods', [
        'code' => 'cash',
        'name' => 'Numerário',
    ]);

    $response = $this->get(route('admin.payment-methods.report'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeader('content-disposition', 'attachment; filename=relatorio-metodos-pagamento.pdf');

    expect(substr($response->getContent(), 0, 5))->toBe('%PDF-');
});
