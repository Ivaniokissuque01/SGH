<?php

use App\Http\Controllers\Admin\EmployeeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RoomTypeController;

Route::view('/dashboard', 'admin.dashboard.index')->name('dashboard');
Route::get('employees/report', [
    EmployeeController::class, 'report',
])->name('employees.report');

Route::patch('employees/{employee}/toggle-status', [
    EmployeeController::class, 'toggleStatus',
])->name('employees.toggle-status');

Route::resource('employees', EmployeeController::class)
    ->except(['destroy']);
Route::get('room-types/report', [RoomTypeController::class, 'report'])
    ->name('room-types.report');

Route::resource('room-types', RoomTypeController::class);
