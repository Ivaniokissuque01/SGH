<?php

use App\Enums\CashRegisterStatus;
use App\Enums\HousekeepingStatus;
use App\Enums\HousekeepingTaskType;
use App\Enums\InvoiceStatus;
use App\Enums\MaintenancePriority;
use App\Enums\MaintenanceStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReservationSource;
use App\Enums\ReservationStatus;
use App\Models\ActivityLog;
use App\Models\CashRegister;
use App\Models\Consumption;
use App\Models\Employee;
use App\Models\Guest;
use App\Models\HousekeepingTask;
use App\Models\Invoice;
use App\Models\MaintenanceOrder;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Reservation;
use App\Models\ReservationGuest;
use App\Models\ReservationRoom;
use App\Models\Room;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Stay;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('full SGH modeling supports group reservations, stays per room, finance, operations and audit logs', function () {
    $this->seed(DatabaseSeeder::class);

    $user = User::factory()->create();
    $employee = Employee::factory()->create();
    $guest = Guest::factory()->create();
    $companion = Guest::factory()->create();
    $roomA = Room::factory()->create();
    $roomB = Room::factory()->create();
    $service = Service::query()->firstOrFail();
    $paymentMethod = PaymentMethod::query()->firstOrFail();

    $reservation = Reservation::query()->create([
        'guest_id' => $guest->id,
        'created_by' => null,
        'check_in_date' => '2026-12-28',
        'check_out_date' => '2026-12-30',
        'total_amount' => 200000,
        'status' => ReservationStatus::Confirmed,
        'source' => ReservationSource::Reception,
    ]);

    expect($reservation->reservation_code)->toStartWith('RES-');

    $resRoomA = ReservationRoom::query()->create([
        'reservation_id' => $reservation->id,
        'room_id' => $roomA->id,
        'check_in_date' => '2026-12-28',
        'check_out_date' => '2026-12-30',
        'adults' => 2,
        'children' => 0,
        'nightly_rate' => 50000,
        'subtotal_amount' => 100000,
        'status' => ReservationStatus::Confirmed,
    ]);
    $resRoomB = ReservationRoom::query()->create([
        'reservation_id' => $reservation->id,
        'room_id' => $roomB->id,
        'check_in_date' => '2026-12-28',
        'check_out_date' => '2026-12-30',
        'adults' => 1,
        'children' => 0,
        'nightly_rate' => 50000,
        'subtotal_amount' => 100000,
        'status' => ReservationStatus::Confirmed,
    ]);

    ReservationGuest::query()->create([
        'reservation_id' => $reservation->id,
        'reservation_room_id' => $resRoomA->id,
        'guest_id' => $companion->id,
        'is_primary' => false,
    ]);

    $stay = Stay::query()->create([
        'reservation_room_id' => $resRoomA->id,
        'checked_in_by' => $user->id,
        'actual_check_in' => now(),
    ]);

    $consumption = Consumption::query()->create([
        'reservation_id' => $reservation->id,
        'reservation_room_id' => $resRoomA->id,
        'service_id' => $service->id,
        'recorded_by' => $user->id,
        'quantity' => 2,
        'unit_price' => $service->unit_price,
        'total_price' => (float) $service->unit_price * 2,
        'consumed_at' => now(),
    ]);

    $cashRegister = CashRegister::query()->create([
        'opened_by' => $user->id,
        'opening_amount' => 50000,
        'status' => CashRegisterStatus::Open,
        'opened_at' => now(),
    ]);

    $payment = Payment::query()->create([
        'reservation_id' => $reservation->id,
        'payment_method_id' => $paymentMethod->id,
        'cash_register_id' => $cashRegister->id,
        'recorded_by' => $user->id,
        'amount' => 100000,
        'status' => PaymentStatus::Paid,
        'paid_at' => now(),
    ]);

    $invoice = Invoice::query()->create([
        'reservation_id' => $reservation->id,
        'guest_id' => $guest->id,
        'issued_by' => $user->id,
        'subtotal_rooms' => 200000,
        'subtotal_services' => $consumption->total_price,
        'grand_total' => 200000 + (float) $consumption->total_price,
        'status' => InvoiceStatus::Issued,
        'issued_at' => now(),
    ]);

    $housekeeping = HousekeepingTask::query()->create([
        'room_id' => $roomB->id,
        'assigned_to' => $employee->id,
        'task_type' => HousekeepingTaskType::CheckoutCleaning,
        'status' => HousekeepingStatus::Pending,
    ]);

    $maintenance = MaintenanceOrder::query()->create([
        'room_id' => $roomB->id,
        'assigned_to' => $employee->id,
        'title' => 'Ar condicionado',
        'priority' => MaintenancePriority::High,
        'status' => MaintenanceStatus::Open,
        'opened_at' => now(),
    ]);

    $log = ActivityLog::query()->create([
        'user_id' => $user->id,
        'action' => 'reservation.created',
        'subject_type' => Reservation::class,
        'subject_id' => $reservation->id,
        'properties' => ['code' => $reservation->reservation_code],
    ]);

    Setting::setValue('finance.tax_rate', '14', 'finance', 'decimal');

    expect($reservation->reservationRooms)->toHaveCount(2)
        ->and($reservation->stays)->toHaveCount(1)
        ->and($stay->checkedInBy->is($user))->toBeTrue()
        ->and($reservation->guests->pluck('id')->all())->toBe([$companion->id])
        ->and($consumption->recorder->is($user))->toBeTrue()
        ->and($payment->receipt_code)->toStartWith('REC-')
        ->and($invoice->invoice_number)->toStartWith('FT ')
        ->and($cashRegister->payments)->toHaveCount(1)
        ->and($housekeeping->assignee->is($employee))->toBeTrue()
        ->and($maintenance->room->is($roomB))->toBeTrue()
        ->and($log->subject->is($reservation))->toBeTrue()
        ->and(Setting::getValue('finance.tax_rate'))->toBe(14.0);
});
