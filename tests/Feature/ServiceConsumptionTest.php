<?php

use App\Enums\ReservationSource;
use App\Enums\ReservationStatus;
use App\Models\Consumption;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\ReservationRoom;
use App\Models\Room;
use App\Models\Service;
use App\Models\Setting;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('services can be created, listed, toggled, edited and deleted when unused', function () {
    authenticateAsAdmin($this);

    $this->post(route('admin.services.store'), [
        'name' => 'Massagem Executiva',
        'category' => 'Bem-estar',
        'unit_price' => '45000.00',
        'is_taxable' => '1',
        'active' => '1',
        'description' => 'Sessão de 60 minutos.',
    ])
        ->assertRedirect(route('admin.services.index'))
        ->assertSessionHas('success', 'Serviço cadastrado com sucesso.');

    $service = Service::query()->firstOrFail();

    expect($service->service_code)->toBe('SRV-001')
        ->and($service->unit_price)->toBe('45000.00')
        ->and($service->is_taxable)->toBeTrue()
        ->and($service->active)->toBeTrue();

    $this->get(route('admin.services.index'))
        ->assertOk()
        ->assertSee('Massagem Executiva')
        ->assertSee('45.000,00 Kz');

    $this->patch(route('admin.services.toggle-status', $service))
        ->assertRedirect(route('admin.services.index'));
    expect($service->fresh()->active)->toBeFalse();

    $this->put(route('admin.services.update', $service), [
        'name' => 'Massagem VIP',
        'category' => 'Bem-estar',
        'unit_price' => '55000.00',
        'is_taxable' => '1',
        'active' => '1',
    ])->assertRedirect(route('admin.services.show', $service));

    expect($service->fresh()->name)->toBe('Massagem VIP');

    $this->delete(route('admin.services.destroy', $service))
        ->assertRedirect(route('admin.services.index'));
    $this->assertDatabaseMissing('services', ['id' => $service->id]);
});

test('recording a consumption snapshots unit price, recalculates reservation totals with IVA and logs activity', function () {
    authenticateAsAdmin($this);

    Setting::setValue('finance.tax_rate', '14', 'finance', 'decimal');

    $guest = Guest::factory()->create();
    $room = Room::factory()->create();
    $service = Service::query()->create([
        'name' => 'Jantar Executivo',
        'category' => 'Restauração',
        'unit_price' => '25000.00',
        'is_taxable' => true,
        'active' => true,
    ]);

    $reservation = Reservation::query()->create([
        'guest_id' => $guest->id,
        'check_in_date' => '2026-12-28',
        'check_out_date' => '2026-12-29',
        'status' => ReservationStatus::CheckedIn,
        'source' => ReservationSource::Reception,
    ]);

    $resRoom = ReservationRoom::query()->create([
        'reservation_id' => $reservation->id,
        'room_id' => $room->id,
        'check_in_date' => '2026-12-28',
        'check_out_date' => '2026-12-29',
        'adults' => 2,
        'children' => 0,
        'nightly_rate' => 100000,
        'subtotal_amount' => 100000,
        'status' => ReservationStatus::CheckedIn,
    ]);

    $this->post(route('admin.consumptions.store'), [
        'reservation_id' => $reservation->id,
        'reservation_room_id' => $resRoom->id,
        'service_id' => $service->id,
        'quantity' => 2,
        'notes' => 'Mesa 4',
    ])->assertRedirect(route('admin.services.index'));

    $consumption = Consumption::query()->firstOrFail();

    // Preço aplicado: 2 x 25.000 = 50.000 Kz
    expect($consumption->unit_price)->toBe('25000.00')
        ->and($consumption->total_price)->toBe('50000.00');

    // Subtotal quartos (100.000) + serviços (50.000) = 150.000 + 14% IVA (21.000) = 171.000
    $reservation->refresh();
    expect($reservation->tax_amount)->toBe('21000.00')
        ->and($reservation->total_amount)->toBe('171000.00');

    // Alterar o preço no catálogo NÃO pode alterar o consumo antigo (snapshot)
    $service->update(['unit_price' => '40000.00']);
    expect($consumption->fresh()->unit_price)->toBe('25000.00')
        ->and($consumption->fresh()->total_price)->toBe('50000.00');

    // Serviço com consumos não pode ser apagado
    $this->delete(route('admin.services.destroy', $service))
        ->assertSessionHas('error', 'Não é possível eliminar um serviço que já possui consumos registados.');
    $this->assertDatabaseHas('services', ['id' => $service->id]);

    // Auditoria registada
    $this->assertDatabaseHas('activity_logs', [
        'action' => 'consumption.recorded',
        'subject_type' => Consumption::class,
        'subject_id' => $consumption->id,
    ]);

    // Remover consumo recalcula a reserva (100.000 + 14% = 114.000)
    $this->delete(route('admin.consumptions.destroy', $consumption))
        ->assertRedirect();
    expect($reservation->fresh()->total_amount)->toBe('114000.00');
});

test('consumptions cannot be recorded on cancelled reservations or inactive services', function () {
    authenticateAsAdmin($this);

    $guest = Guest::factory()->create();
    $cancelled = Reservation::query()->create([
        'guest_id' => $guest->id,
        'check_in_date' => '2026-12-28',
        'check_out_date' => '2026-12-29',
        'status' => ReservationStatus::Cancelled,
        'source' => ReservationSource::Reception,
    ]);
    $active = Reservation::query()->create([
        'guest_id' => $guest->id,
        'check_in_date' => '2026-12-28',
        'check_out_date' => '2026-12-29',
        'status' => ReservationStatus::Confirmed,
        'source' => ReservationSource::Reception,
    ]);
    $inactiveService = Service::query()->create([
        'name' => 'Serviço Desactivado',
        'category' => 'Outros',
        'unit_price' => '10000.00',
        'active' => false,
    ]);

    $this->post(route('admin.consumptions.store'), [
        'reservation_id' => $cancelled->id,
        'service_id' => $inactiveService->id,
        'quantity' => 1,
    ])->assertSessionHasErrors('reservation_id');

    $this->post(route('admin.consumptions.store'), [
        'reservation_id' => $active->id,
        'service_id' => $inactiveService->id,
        'quantity' => 1,
    ])->assertSessionHasErrors('service_id');
});

test('service and consumption PDF reports download successfully', function () {
    authenticateAsAdmin($this);

    $this->seed(ServiceSeeder::class);

    $this->get(route('admin.services.report'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeader('content-disposition', 'attachment; filename=relatorio-servicos.pdf');

    $this->get(route('admin.consumptions.report'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeader('content-disposition', 'attachment; filename=relatorio-consumos.pdf');
});
