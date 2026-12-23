<?php

use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'can:access-admin-panel'])->group(function (): void {
    Route::view('/dashboard', 'admin.dashboard.index')->name('dashboard');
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
});
