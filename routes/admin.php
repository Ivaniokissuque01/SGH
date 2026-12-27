<?php

use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\OperationsController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\ServiceConsumptionController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::view('/dashboard', 'admin.dashboard.index')->name('dashboard');

Route::get('reservations', [OperationsController::class, 'reservations'])->name('reservations.index');
Route::get('checkin', [OperationsController::class, 'checkin'])->name('checkin.index');
Route::get('services', [ServiceConsumptionController::class, 'index'])->name('services.index');
Route::post('services/catalog', [ServiceController::class, 'store'])->name('services.store');
Route::post('reservations', [ReservationController::class, 'store'])->name('reservations.store');
Route::resource('service-consumptions', ServiceConsumptionController::class)
    ->except(['index'])
    ->parameters(['service-consumptions' => 'serviceConsumption']);
Route::get('payments', [OperationsController::class, 'payments'])->name('payments.index');
Route::get('reports', [OperationsController::class, 'reports'])->name('reports.index');
Route::get('settings', [OperationsController::class, 'settings'])->name('settings.index');

Route::get('clients/report', [ClientController::class, 'report'])->name('clients.report');
Route::resource('clients', ClientController::class);

Route::get('employees/report', [EmployeeController::class, 'report'])->name('employees.report');
Route::patch('employees/{employee}/toggle-status', [EmployeeController::class, 'toggleStatus'])
    ->name('employees.toggle-status');
Route::resource('employees', EmployeeController::class)->except(['destroy']);

Route::get('rooms/report', [RoomController::class, 'report'])->name('rooms.report');
Route::patch('rooms/{room}/status', [RoomController::class, 'changeStatus'])->name('rooms.status');
Route::patch('rooms/{room}/deactivate', [RoomController::class, 'deactivate'])->name('rooms.deactivate');
Route::resource('rooms', RoomController::class)->except(['destroy']);

Route::get('room-types/report', [RoomTypeController::class, 'report'])->name('room-types.report');
Route::patch('room-types/{roomType}/toggle-status', [RoomTypeController::class, 'toggleStatus'])
    ->name('room-types.toggle-status');
Route::resource('room-types', RoomTypeController::class)
    ->parameters(['room-types' => 'roomType']);

Route::get('profiles/report', [ProfileController::class, 'report'])->name('profiles.report');
Route::resource('profiles', ProfileController::class);

Route::get('payment-methods/report', [PaymentMethodController::class, 'report'])->name('payment-methods.report');
Route::patch('payment-methods/{paymentMethod}/toggle-status', [PaymentMethodController::class, 'toggleStatus'])
    ->name('payment-methods.toggle-status');
Route::resource('payment-methods', PaymentMethodController::class)
    ->parameters(['payment-methods' => 'paymentMethod']);

Route::get('guests/report', [GuestController::class, 'report'])->name('guests.report');
Route::resource('guests', GuestController::class);
