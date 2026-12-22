<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::view('/dashboard', 'admin.dashboard.index')->name('dashboard');
Route::get('clients/report', [ClientController::class, 'report'])->name('clients.report');
Route::resource('clients', ClientController::class);
Route::get('rooms/report', [RoomController::class, 'report'])->name('rooms.report');
Route::patch('rooms/{room}/status', [RoomController::class, 'changeStatus'])->name('rooms.status');
Route::patch('rooms/{room}/deactivate', [RoomController::class, 'deactivate'])->name('rooms.deactivate');
Route::resource('rooms', RoomController::class)->except(['destroy']);
