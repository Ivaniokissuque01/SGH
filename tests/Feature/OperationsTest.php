<?php

use App\Enums\EntityStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Models\Guest;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the Hotel Miradouro Liquid Glass dashboard renders KPIs, navigation and command palette', function () {
    authenticateAsAdmin($this);

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Hotel Miradouro')
        ->assertSee('Painel Principal')
        ->assertSee('Taxa de Ocupação')
        ->assertSee('Quartos Disponíveis')
        ->assertSee('Check-ins / Check-outs do Dia')
        ->assertSee('Receita Mensal (Kz)')
        ->assertSee('Movimentos do Dia')
        ->assertSee('Ctrl+K')
        ->assertSee('+ Nova Reserva')
        ->assertSee('assest/css/liquid-glass.css')
        ->assertSee('assest/js/liquid-glass.js')
        ->assertSee('0,0%')
        ->assertDontSee('Eng.º Mateus Kassoma')
        ->assertDontSee('14.850.000 Kz');
});

test('all Hotel Miradouro operational views render with Portuguese Angola copy and Kz formatting', function () {
    authenticateAsAdmin($this);

    $this->get(route('admin.reservations.index'))
        ->assertOk()
        ->assertSee('Gestão de Reservas')
        ->assertSee('+ Nova Reserva');

    $this->get(route('admin.checkin.index'))
        ->assertOk()
        ->assertSee('Chegadas de Hoje')
        ->assertSee('Partidas de Hoje');

    $this->get(route('admin.services.index'))
        ->assertOk()
        ->assertSee('Serviços & Consumos')
        ->assertSee('Kz');

    $this->get(route('admin.payments.index'))
        ->assertOk()
        ->assertSee('Pagamentos & Facturas')
        ->assertSee('Ainda não existem pagamentos registados.')
        ->assertDontSee('Mateus Kassoma');

    $this->get(route('admin.reports.index'))
        ->assertOk()
        ->assertSee('Centro de Relatórios');

    $this->get(route('admin.settings.index'))
        ->assertOk()
        ->assertSee('Definições da Unidade')
        ->assertSee('Hotel Miradouro')
        ->assertSee('Kz (AOA)');
});

test('the dashboard uses current room, reservation and payment records', function () {
    authenticateAsAdmin($this);

    $guest = Guest::factory()->create([
        'name' => 'Alda Miguel',
        'document_number' => 'ID-010',
    ]);
    Room::factory()->create(['status' => RoomStatus::Occupied]);
    $arrivalRoom = Room::factory()->create(['room_number' => '821']);
    $reservation = Reservation::factory()->for($guest)->create([
        'check_in_date' => today()->toDateString(),
        'check_out_date' => today()->addDay()->toDateString(),
        'status' => ReservationStatus::Confirmed,
        'total_amount' => 120000,
    ]);
    $reservation->reservationRooms()->create([
        'room_id' => $arrivalRoom->id,
        'check_in_date' => today()->toDateString(),
        'check_out_date' => today()->addDay()->toDateString(),
        'adults' => 1,
        'children' => 0,
        'nightly_rate' => $arrivalRoom->effective_price,
        'subtotal_amount' => 120000,
        'status' => ReservationStatus::Confirmed,
    ]);
    $paymentMethod = PaymentMethod::factory()->create(['name' => 'Transferência de Teste']);
    Payment::query()->create([
        'reservation_id' => $reservation->id,
        'payment_method_id' => $paymentMethod->id,
        'amount' => 50000,
        'status' => PaymentStatus::Paid,
        'paid_at' => now(),
    ]);

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Alda Miguel')
        ->assertSee($reservation->code)
        ->assertSee('Quarto 821')
        ->assertSee('50,0%')
        ->assertSee('50.000,00 Kz')
        ->assertDontSee('Eng.º Mateus Kassoma')
        ->assertDontSee('MRD-2051');
});

test('check-in and payment pages show records from the database', function () {
    authenticateAsAdmin($this);

    $guest = Guest::factory()->create(['name' => 'Marta da Silva']);
    $room = Room::factory()->create(['room_number' => '914']);
    $reservation = Reservation::factory()->for($guest)->create([
        'check_in_date' => today()->toDateString(),
        'check_out_date' => today()->addDay()->toDateString(),
        'status' => ReservationStatus::Confirmed,
        'total_amount' => 90000,
    ]);
    $reservation->reservationRooms()->create([
        'room_id' => $room->id,
        'check_in_date' => today()->toDateString(),
        'check_out_date' => today()->addDay()->toDateString(),
        'adults' => 1,
        'children' => 0,
        'nightly_rate' => $room->effective_price,
        'subtotal_amount' => 90000,
        'status' => ReservationStatus::Confirmed,
    ]);
    $paymentMethod = PaymentMethod::factory()->create(['name' => 'TPA Teste']);
    Payment::query()->create([
        'reservation_id' => $reservation->id,
        'payment_method_id' => $paymentMethod->id,
        'amount' => 25000,
        'status' => PaymentStatus::Paid,
        'reference' => 'TX-914',
        'paid_at' => now(),
    ]);

    $this->get(route('admin.checkin.index'))
        ->assertOk()
        ->assertSee('Marta da Silva')
        ->assertSee($reservation->code)
        ->assertSee('14:00')
        ->assertDontSee('Eng.º Mateus Kassoma');

    $this->get(route('admin.payments.index'))
        ->assertOk()
        ->assertSee('Modo de teste/manual')
        ->assertSee('Marta da Silva')
        ->assertSee('TPA Teste')
        ->assertSee('TX-914')
        ->assertSee('25.000,00 Kz')
        ->assertDontSee('Esperança Tchindombe');
});

test('hotel settings are validated, persisted and shown throughout the interface', function () {
    authenticateAsAdmin($this);

    $settings = [
        'name' => 'Pousada do Mar',
        'tax_id' => '5417000000',
        'address' => 'Baía de Luanda',
        'check_in_time' => '15:30',
        'check_out_time' => '11:30',
    ];

    $this->put(route('admin.settings.update'), $settings)
        ->assertRedirect(route('admin.settings.index'))
        ->assertSessionHas('success', 'Definições da unidade actualizadas.');

    $this->assertDatabaseHas('settings', [
        'key' => 'hotel.name',
        'value' => 'Pousada do Mar',
    ]);
    $this->assertDatabaseHas('settings', [
        'key' => 'operations.check_in_time',
        'value' => '15:30',
    ]);

    $this->get(route('admin.settings.index'))
        ->assertOk()
        ->assertSee('Pousada do Mar')
        ->assertSee('Baía de Luanda')
        ->assertSee('15:30');

    $this->from(route('admin.settings.index'))
        ->put(route('admin.settings.update'), [...$settings, 'check_out_time' => '25:61'])
        ->assertRedirect(route('admin.settings.index'))
        ->assertSessionHasErrors('check_out_time');

    $this->assertDatabaseHas('settings', [
        'key' => 'operations.check_out_time',
        'value' => '11:30',
    ]);
});

test('a payment can be recorded against an active reservation', function () {
    $admin = authenticateAsAdmin($this);
    $reservation = Reservation::factory()->create(['total_amount' => 100000]);
    $paymentMethod = PaymentMethod::factory()->create(['name' => 'TPA Dinâmico']);

    $this->post(route('admin.payments.store'), [
        'reservation_id' => $reservation->id,
        'payment_method_id' => $paymentMethod->id,
        'amount' => 42500,
        'reference' => 'TPA-REF-001',
    ])
        ->assertRedirect(route('admin.payments.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('payments', [
        'reservation_id' => $reservation->id,
        'payment_method_id' => $paymentMethod->id,
        'recorded_by' => $admin->id,
        'amount' => '42500.00',
        'reference' => 'TPA-REF-001',
        'status' => PaymentStatus::Paid->value,
    ]);

    $this->get(route('admin.payments.index'))
        ->assertOk()
        ->assertSee($reservation->guest->name)
        ->assertSee('TPA Dinâmico')
        ->assertSee('TPA-REF-001');
});

test('a payment method that requires a reference rejects an empty reference', function () {
    authenticateAsAdmin($this);
    $reservation = Reservation::factory()->create(['total_amount' => 5000]);
    $paymentMethod = PaymentMethod::factory()->create(['requires_reference' => true]);

    $this->from(route('admin.payments.index'))
        ->post(route('admin.payments.store'), [
            'reservation_id' => $reservation->id,
            'payment_method_id' => $paymentMethod->id,
            'amount' => 1000,
        ])
        ->assertRedirect(route('admin.payments.index'))
        ->assertSessionHasErrors([
            'reference' => 'Este método de pagamento exige uma referência.',
        ]);

    $this->assertDatabaseCount('payments', 0);
});

test('payments cannot exceed the remaining reservation balance', function () {
    authenticateAsAdmin($this);
    $reservation = Reservation::factory()->create(['total_amount' => 1000]);
    $paymentMethod = PaymentMethod::factory()->create();

    $this->from(route('admin.payments.index'))
        ->post(route('admin.payments.store'), [
            'reservation_id' => $reservation->id,
            'payment_method_id' => $paymentMethod->id,
            'amount' => 1000.01,
        ])
        ->assertRedirect(route('admin.payments.index'))
        ->assertSessionHasErrors([
            'amount' => 'O montante não pode exceder o saldo pendente da reserva.',
        ]);

    $this->assertDatabaseCount('payments', 0);
});

test('payments reject amounts with more than two decimal places', function () {
    authenticateAsAdmin($this);
    $reservation = Reservation::factory()->create(['total_amount' => 1000]);
    $paymentMethod = PaymentMethod::factory()->create();

    $this->from(route('admin.payments.index'))
        ->post(route('admin.payments.store'), [
            'reservation_id' => $reservation->id,
            'payment_method_id' => $paymentMethod->id,
            'amount' => '25.123',
        ])
        ->assertRedirect(route('admin.payments.index'))
        ->assertSessionHasErrors([
            'amount' => 'O montante deve ter no máximo duas casas decimais.',
        ]);

    $this->assertDatabaseCount('payments', 0);
});

test('payments cannot be recorded for cancelled reservations', function () {
    authenticateAsAdmin($this);
    $reservation = Reservation::factory()->create(['status' => ReservationStatus::Cancelled]);
    $paymentMethod = PaymentMethod::factory()->create();

    $this->from(route('admin.payments.index'))
        ->post(route('admin.payments.store'), [
            'reservation_id' => $reservation->id,
            'payment_method_id' => $paymentMethod->id,
            'amount' => 1000,
        ])
        ->assertRedirect(route('admin.payments.index'))
        ->assertSessionHasErrors('reservation_id');

    $this->assertDatabaseCount('payments', 0);
});

test('a reservation is saved and appears in the reservations list', function () {
    authenticateAsAdmin($this);

    $guest = Guest::factory()->create();
    $room = Room::factory()->create();
    $paymentMethod = PaymentMethod::factory()->create(['name' => 'Numerário']);
    $checkIn = now()->addDays(2)->toDateString();
    $checkOut = now()->addDays(4)->toDateString();

    $this->post(route('admin.reservations.store'), [
        'guest_id' => $guest->id,
        'room_id' => $room->id,
        'check_in_date' => $checkIn,
        'check_out_date' => $checkOut,
        'adults' => 1,
        'children' => 0,
    ])
        ->assertRedirect(route('admin.reservations.index'))
        ->assertSessionHas('success', 'Reserva MRD-0001 criada com sucesso.');

    $reservation = Reservation::query()->with('reservationRooms')->firstOrFail();

    expect($reservation->total_amount)->toBe(number_format(2 * (float) $room->effective_price, 2, '.', ''))
        ->and($reservation->reservationRooms->first()->room_id)->toBe($room->id);

    $this->get(route('admin.reservations.index'))
        ->assertOk()
        ->assertSee($reservation->code)
        ->assertSee($guest->name)
        ->assertSee($room->room_number)
        ->assertSee('Pagamento agora (opcional)')
        ->assertSee($paymentMethod->name);

    $this->assertDatabaseCount('payments', 0);
});

test('inactive guests are not offered or accepted for new reservations', function () {
    authenticateAsAdmin($this);

    $inactiveGuest = Guest::factory()->create([
        'name' => 'Hóspede Inactivo',
        'status' => EntityStatus::Inactive,
    ]);
    $room = Room::factory()->create();

    $this->get(route('admin.reservations.index'))
        ->assertOk()
        ->assertDontSee('Hóspede Inactivo');

    $this->from(route('admin.reservations.index'))
        ->post(route('admin.reservations.store'), [
            'guest_id' => $inactiveGuest->id,
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(2)->toDateString(),
            'check_out_date' => now()->addDays(3)->toDateString(),
            'adults' => 1,
        ])
        ->assertRedirect(route('admin.reservations.index'))
        ->assertSessionHasErrors([
            'guest_id' => 'Seleccione um hóspede activo para criar a reserva.',
        ]);

    $this->assertDatabaseCount('reservations', 0);
});

test('a reservation can record a partial payment while it is created', function () {
    $admin = authenticateAsAdmin($this);
    $guest = Guest::factory()->create();
    $room = Room::factory()->create(['price_per_night_override' => 10000]);
    $paymentMethod = PaymentMethod::factory()->create(['requires_reference' => true]);
    $checkIn = now()->addDays(2)->toDateString();
    $checkOut = now()->addDays(4)->toDateString();

    $this->post(route('admin.reservations.store'), [
        'guest_id' => $guest->id,
        'room_id' => $room->id,
        'check_in_date' => $checkIn,
        'check_out_date' => $checkOut,
        'adults' => 1,
        'children' => 0,
        'payment_method_id' => $paymentMethod->id,
        'payment_amount' => '5000.00',
        'reference' => 'TEST-RES-001',
    ])
        ->assertRedirect(route('admin.reservations.index'))
        ->assertSessionHas('success');

    $reservation = Reservation::query()->with('payments')->firstOrFail();
    $payment = $reservation->payments->firstOrFail();

    expect($reservation->total_amount)->toBe('20000.00')
        ->and($payment->amount)->toBe('5000.00')
        ->and($payment->reference)->toBe('TEST-RES-001')
        ->and($payment->recorded_by)->toBe($admin->id)
        ->and($payment->receipt_code)->toStartWith('REC-');

    $this->assertDatabaseHas('payments', [
        'reservation_id' => $reservation->id,
        'payment_method_id' => $paymentMethod->id,
        'status' => PaymentStatus::Paid->value,
    ]);
});

test('a reservation with a method requiring a reference is not saved without one', function () {
    authenticateAsAdmin($this);
    $guest = Guest::factory()->create();
    $room = Room::factory()->create();
    $paymentMethod = PaymentMethod::factory()->create(['requires_reference' => true]);

    $this->from(route('admin.reservations.index'))
        ->post(route('admin.reservations.store'), [
            'guest_id' => $guest->id,
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(2)->toDateString(),
            'check_out_date' => now()->addDays(3)->toDateString(),
            'adults' => 1,
            'payment_method_id' => $paymentMethod->id,
            'payment_amount' => '1000.00',
        ])
        ->assertRedirect(route('admin.reservations.index'))
        ->assertSessionHasErrors([
            'reference' => 'Este método de pagamento exige uma referência.',
        ]);

    $this->assertDatabaseCount('reservations', 0);
    $this->assertDatabaseCount('payments', 0);
});

test('a reservation cannot be saved when its initial payment exceeds the reservation total', function () {
    authenticateAsAdmin($this);
    $guest = Guest::factory()->create();
    $room = Room::factory()->create(['price_per_night_override' => 10000]);
    $paymentMethod = PaymentMethod::factory()->create();

    $this->from(route('admin.reservations.index'))
        ->post(route('admin.reservations.store'), [
            'guest_id' => $guest->id,
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(2)->toDateString(),
            'check_out_date' => now()->addDays(3)->toDateString(),
            'adults' => 1,
            'payment_method_id' => $paymentMethod->id,
            'payment_amount' => '10000.01',
        ])
        ->assertRedirect(route('admin.reservations.index'))
        ->assertSessionHasErrors([
            'payment_amount' => 'O montante não pode exceder o total da reserva.',
        ]);

    $this->assertDatabaseCount('reservations', 0);
    $this->assertDatabaseCount('payments', 0);
});

test('a room cannot be booked for overlapping dates', function () {
    authenticateAsAdmin($this);

    $guest = Guest::factory()->create();
    $room = Room::factory()->create();
    $checkIn = now()->addDays(3)->toDateString();
    $checkOut = now()->addDays(5)->toDateString();
    $reservation = Reservation::factory()->for($guest)->create([
        'check_in_date' => $checkIn,
        'check_out_date' => $checkOut,
        'status' => ReservationStatus::Confirmed,
    ]);

    $reservation->reservationRooms()->create([
        'room_id' => $room->id,
        'check_in_date' => $checkIn,
        'check_out_date' => $checkOut,
        'adults' => 1,
        'children' => 0,
        'nightly_rate' => $room->effective_price,
        'subtotal_amount' => (float) $room->effective_price * 2,
        'status' => ReservationStatus::Confirmed,
    ]);

    $this->from(route('admin.reservations.index'))
        ->post(route('admin.reservations.store'), [
            'guest_id' => Guest::factory()->create()->id,
            'room_id' => $room->id,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'adults' => 1,
            'children' => 0,
        ])
        ->assertRedirect(route('admin.reservations.index'))
        ->assertSessionHasErrors('room_id');

    $this->assertDatabaseCount('reservations', 1);
});
