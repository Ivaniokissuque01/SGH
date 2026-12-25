<?php

use App\Models\PaymentMethod;
use App\Models\User;
use Database\Seeders\PaymentMethodSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('guests cannot access payment method management', function () {
    $this->get(route('admin.payment-methods.index'))
        ->assertRedirect(route('login'));
});

test('non-admin users cannot access payment method management', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.payment-methods.index'))
        ->assertForbidden();
});

test('payment methods can be registered and listed', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('admin.payment-methods.create'))
        ->assertOk()
        ->assertSee('Nome do método de pagamento')
        ->assertSee('Estado');

    $this->post(route('admin.payment-methods.store'), [
        'name' => 'Multicaixa Express',
        'active' => '1',
    ])
        ->assertRedirect(route('admin.payment-methods.index'))
        ->assertSessionHas('success', 'Método de pagamento cadastrado com sucesso.');

    $paymentMethod = PaymentMethod::query()->firstOrFail();

    expect($paymentMethod->name)->toBe('Multicaixa Express')
        ->and($paymentMethod->active)->toBeTrue();

    $this->get(route('admin.payment-methods.index'))
        ->assertOk()
        ->assertSee('Multicaixa Express')
        ->assertSee('Activo');
});

test('payment method names are required and unique in validation and database', function () {
    $this->actingAs(User::factory()->admin()->create());
    $paymentMethod = PaymentMethod::factory()->create(['name' => 'Numerário']);

    $this->from(route('admin.payment-methods.create'))
        ->post(route('admin.payment-methods.store'), [])
        ->assertRedirect(route('admin.payment-methods.create'))
        ->assertSessionHasErrors(['name', 'active']);

    $this->from(route('admin.payment-methods.create'))
        ->post(route('admin.payment-methods.store'), [
            'name' => 'Numerário',
            'active' => '1',
        ])
        ->assertRedirect(route('admin.payment-methods.create'))
        ->assertSessionHasErrors([
            'name' => 'Já existe um método de pagamento com este nome.',
        ]);

    expect(fn () => DB::table('payment_methods')->insert([
        'name' => $paymentMethod->name,
        'active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);
});

test('payment method search status filter and pagination work', function () {
    $this->actingAs(User::factory()->admin()->create());

    PaymentMethod::factory()->create(['name' => 'Cartão TPA Activo', 'active' => true]);
    PaymentMethod::factory()->create(['name' => 'Cartão TPA Inactivo', 'active' => false]);
    PaymentMethod::factory()->create(['name' => 'Cheque', 'active' => false]);

    $this->get(route('admin.payment-methods.index', [
        'search' => 'Cartão',
        'active' => '0',
    ]))
        ->assertOk()
        ->assertSee('Cartão TPA Inactivo')
        ->assertDontSee('Cartão TPA Activo')
        ->assertDontSee('Cheque');

    PaymentMethod::factory()->create([
        'name' => 'Método Antigo',
        'created_at' => now()->subDay(),
    ]);
    PaymentMethod::factory()->count(10)->create();

    $this->get(route('admin.payment-methods.index'))
        ->assertOk()
        ->assertSee('A mostrar 1 a 10 de 14 métodos de pagamento')
        ->assertDontSee('Método Antigo');

    $this->get(route('admin.payment-methods.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('Método Antigo');
});

test('payment methods can be viewed edited toggled and deleted', function () {
    $this->actingAs(User::factory()->admin()->create());
    $paymentMethod = PaymentMethod::factory()->create([
        'name' => 'Transferência Bancária',
        'active' => true,
    ]);

    $this->get(route('admin.payment-methods.show', $paymentMethod))
        ->assertOk()
        ->assertSee('Transferência Bancária')
        ->assertSee('Activo');

    $this->get(route('admin.payment-methods.edit', $paymentMethod))
        ->assertOk()
        ->assertSee('value="Transferência Bancária"', false);

    $this->put(route('admin.payment-methods.update', $paymentMethod), [
        'name' => 'Transferência Bancária',
        'active' => '0',
    ])
        ->assertRedirect(route('admin.payment-methods.show', $paymentMethod))
        ->assertSessionHas('success', 'Método de pagamento actualizado com sucesso.');

    expect($paymentMethod->fresh()->active)->toBeFalse();

    $this->patch(route('admin.payment-methods.toggle-status', $paymentMethod))
        ->assertRedirect(route('admin.payment-methods.index'))
        ->assertSessionHas('success', 'Método de pagamento activado com sucesso.');

    expect($paymentMethod->fresh()->active)->toBeTrue();

    $this->patch(route('admin.payment-methods.toggle-status', $paymentMethod))
        ->assertRedirect(route('admin.payment-methods.index'))
        ->assertSessionHas('success', 'Método de pagamento desactivado com sucesso.');

    expect($paymentMethod->fresh()->active)->toBeFalse();

    $this->delete(route('admin.payment-methods.destroy', $paymentMethod))
        ->assertRedirect(route('admin.payment-methods.index'))
        ->assertSessionHas('success', 'Método de pagamento eliminado com sucesso.');

    $this->assertDatabaseMissing('payment_methods', ['id' => $paymentMethod->id]);
});

test('payment method reports filter records and calculate totals', function () {
    $this->actingAs(User::factory()->admin()->create());

    $matching = PaymentMethod::factory()->create([
        'name' => 'Multicaixa',
        'active' => true,
        'created_at' => Carbon::parse('2026-10-12 10:00:00'),
    ]);
    PaymentMethod::factory()->create([
        'name' => 'Multicaixa Antigo',
        'active' => true,
        'created_at' => Carbon::parse('2026-10-10 10:00:00'),
    ]);
    PaymentMethod::factory()->create([
        'name' => 'Numerário',
        'active' => false,
        'created_at' => Carbon::parse('2026-10-12 10:00:00'),
    ]);

    $this->get(route('admin.payment-methods.report', [
        'name' => 'Multicaixa',
        'active' => '1',
        'start_date' => '2026-10-12',
        'end_date' => '2026-10-12',
    ]))
        ->assertOk()
        ->assertViewIs('admin.payment-methods.report')
        ->assertViewHas('paymentMethods', fn ($methods) => $methods->modelKeys() === [$matching->id])
        ->assertViewHas('totalPaymentMethods', 1)
        ->assertViewHas('activePaymentMethods', 1)
        ->assertViewHas('inactivePaymentMethods', 0);
});

test('payment method active defaults to true and seeder is idempotent', function () {
    $method = PaymentMethod::query()->create(['name' => 'Referência']);

    expect($method->fresh()->active)->toBeTrue();

    $this->seed(PaymentMethodSeeder::class);
    $this->seed(PaymentMethodSeeder::class);

    expect(PaymentMethod::query()->where('name', 'Numerário')->count())->toBe(1);
});
