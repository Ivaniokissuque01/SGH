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

test('service use is started from a guest reservation and sent to the billable consumption flow', function () {
    authenticateAsAdmin($this);

    $guest = Guest::factory()->create();
    $reservation = Reservation::factory()->for($guest)->create(['code' => 'RSV-2051']);

    $this->get(route('admin.reservations.index'))
        ->assertOk()
        ->assertSee(route('admin.consumptions.create', ['reservation_id' => $reservation->id]));

    $this->get(route('admin.service-consumptions.create'))
        ->assertRedirect(route('admin.consumptions.create'));

    $this->get(route('admin.consumptions.create', ['reservation_id' => $reservation->id]))
        ->assertOk()
        ->assertSee($guest->name)
        ->assertSee('Registar utilização e lançar na conta');
});

test('legacy service consumption records remain readable but are marked as not billed', function () {
    authenticateAsAdmin($this);

    $consumption = ServiceConsumption::factory()->create();

    $this->get(route('admin.service-consumptions.show', $consumption))
        ->assertOk()
        ->assertSee('não foi lançado na conta da reserva')
        ->assertDontSee('Editar consumo');
});

test('legacy service consumption records cannot be created or changed through the retired form routes', function () {
    authenticateAsAdmin($this);

    $consumption = ServiceConsumption::factory()->create();

    $this->post('/admin/service-consumptions', [])
        ->assertNotFound();

    $this->put('/admin/service-consumptions/'.$consumption->id, [])
        ->assertMethodNotAllowed();

    $this->delete('/admin/service-consumptions/'.$consumption->id)
        ->assertMethodNotAllowed();

    $this->assertModelExists($consumption);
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
