<?php

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\Service;
use App\Models\ServiceConsumption;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('services and reservations can be registered for consumption records', function () {
    authenticateAsAdmin($this);

    $guest = Guest::factory()->create();
    $room = Room::factory()->create();

    $this->post(route('admin.services.store'), [
        'name' => 'Lavandaria Express',
        'category' => 'Governança',
        'unit_price' => '18500.00',
    ])
        ->assertRedirect(route('admin.services.index'))
        ->assertSessionHas('success', 'Serviço cadastrado com sucesso.');

    $service = Service::query()->where('name', 'Lavandaria Express')->firstOrFail();

    $this->post(route('admin.reservations.store'), [
        'code' => 'RSV-2040',
        'guest_id' => $guest->id,
        'room_id' => $room->id,
        'check_in_date' => now()->addDays(2)->toDateString(),
        'check_out_date' => now()->addDays(3)->toDateString(),
        'adults' => 1,
        'children' => 0,
    ])
        ->assertRedirect(route('admin.reservations.index'))
        ->assertSessionHas('success', 'Reserva RSV-2040 criada com sucesso.');

    $reservation = Reservation::query()->where('code', 'RSV-2040')->firstOrFail();

    $this->get(route('admin.reservations.index'))
        ->assertOk()
        ->assertSee($reservation->code)
        ->assertSee($guest->name)
        ->assertSee($room->room_number);
    $this->assertModelExists($service);
});

test('a consumption records its applied unit price and displays the related reservation and service', function () {
    authenticateAsAdmin($this);

    $guest = Guest::factory()->create();
    $reservation = Reservation::factory()->for($guest)->create(['code' => 'RSV-2051']);
    $service = Service::factory()->create([
        'name' => 'Spa',
        'unit_price' => '55000.00',
    ]);

    $this->get(route('admin.service-consumptions.create'))
        ->assertOk()
        ->assertSee('Preço unitário aplicado');

    $this->post(route('admin.service-consumptions.store'), [
        'reservation_id' => $reservation->id,
        'service_id' => $service->id,
        'quantity' => 2,
        'unit_price' => '52500.00',
        'consumed_at' => '2026-12-27T18:35',
    ])
        ->assertRedirect(route('admin.services.index'))
        ->assertSessionHas('success', 'Consumo de serviço registado com sucesso.');

    $consumption = ServiceConsumption::query()->firstOrFail();

    expect($consumption->unit_price)->toBe('52500.00')
        ->and($consumption->reservation->is($reservation))->toBeTrue()
        ->and($consumption->service->is($service))->toBeTrue();

    $service->update(['unit_price' => '60000.00']);

    expect($consumption->fresh()->unit_price)->toBe('52500.00');

    $this->get(route('admin.service-consumptions.show', $consumption))
        ->assertOk()
        ->assertSee($reservation->code)
        ->assertSee($guest->name)
        ->assertSee('105.000,00 Kz');
});

test('invalid consumption references and quantities are rejected without saving', function () {
    authenticateAsAdmin($this);

    $this->from(route('admin.service-consumptions.create'))
        ->post(route('admin.service-consumptions.store'), [
            'reservation_id' => 999,
            'service_id' => 999,
            'quantity' => 0,
            'unit_price' => '-1',
            'consumed_at' => 'not-a-date',
        ])
        ->assertRedirect(route('admin.service-consumptions.create'))
        ->assertSessionHasErrors([
            'reservation_id',
            'service_id',
            'quantity',
            'unit_price',
            'consumed_at',
        ]);

    $reservation = Reservation::factory()->create();
    $service = Service::factory()->create();

    $this->from(route('admin.service-consumptions.create'))
        ->post(route('admin.service-consumptions.store'), [
            'reservation_id' => $reservation->id,
            'service_id' => $service->id,
            'quantity' => 1,
            'unit_price' => '12.345',
            'consumed_at' => '2026-12-27T18:35',
        ])
        ->assertRedirect(route('admin.service-consumptions.create'))
        ->assertSessionHasErrors(['unit_price']);

    $this->assertDatabaseCount('service_consumptions', 0);
});

test('consumptions can be updated and deleted', function () {
    authenticateAsAdmin($this);

    $consumption = ServiceConsumption::factory()->create();
    $reservation = Reservation::factory()->create();
    $service = Service::factory()->create();

    $this->put(route('admin.service-consumptions.update', $consumption), [
        'reservation_id' => $reservation->id,
        'service_id' => $service->id,
        'quantity' => 3,
        'unit_price' => '12000.00',
        'consumed_at' => '2026-12-26T12:15',
    ])
        ->assertRedirect(route('admin.service-consumptions.show', $consumption))
        ->assertSessionHas('success', 'Consumo actualizado com sucesso.');

    expect($consumption->fresh()->quantity)->toBe(3)
        ->and($consumption->fresh()->unit_price)->toBe('12000.00');

    $this->delete(route('admin.service-consumptions.destroy', $consumption))
        ->assertRedirect(route('admin.services.index'))
        ->assertSessionHas('success', 'Consumo eliminado com sucesso.');

    $this->assertDatabaseMissing('service_consumptions', ['id' => $consumption->id]);
});

test('a service with additional consumption records cannot be deleted', function () {
    authenticateAsAdmin($this);

    $service = Service::factory()->create();
    ServiceConsumption::factory()->for($service)->create();

    $this->delete(route('admin.services.destroy', $service))
        ->assertRedirect()
        ->assertSessionHas('error', 'Não é possível eliminar um serviço que já possui consumos registados.');

    $this->assertModelExists($service);
});
