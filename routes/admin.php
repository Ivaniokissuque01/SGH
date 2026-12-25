<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RoomTypeController;

Route::view('/dashboard', 'admin.dashboard.index')->name('dashboard');
<<<<<<< HEAD
Route::get('clients/report', [ClientController::class, 'report'])->name('clients.report');
Route::resource('clients', ClientController::class);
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
=======
>>>>>>> 890958cc78ad9d409b7790dee5ab1a2cffe49b09
