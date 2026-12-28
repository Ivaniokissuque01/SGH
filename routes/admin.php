<?php

use App\Http\Controllers\Admin\ConsumptionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\OperationsController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\ServiceConsumptionController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas Administrativas (prefixo /admin, nome admin.*)
|--------------------------------------------------------------------------
| Todas as rotas exigem uma sessão activa. Todas as contas activas têm acesso igual.
*/

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Reservas e Check-in / Check-out (com relatórios PDF individuais).
Route::get('reservations/report', [ReservationController::class, 'report'])->name('reservations.report');
Route::get('reservations', [OperationsController::class, 'reservations'])->name('reservations.index');
Route::post('reservations', [ReservationController::class, 'store'])->name('reservations.store');

Route::get('checkin/report', [OperationsController::class, 'checkinReport'])->name('checkin.report');
Route::get('checkin', [OperationsController::class, 'checkin'])->name('checkin.index');

Route::resource('service-consumptions', ServiceConsumptionController::class)
    ->except(['index'])
    ->parameters(['service-consumptions' => 'serviceConsumption']);

// Pagamentos (método de pagamento como atributo directo, com relatório PDF individual).
Route::get('payments/report', [PaymentController::class, 'report'])->name('payments.report');
Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');

// Centro de Relatórios (Balanço Geral consolidado + PDF).
Route::get('reports/general', [OperationsController::class, 'generalReport'])->name('reports.general');
Route::get('reports', [OperationsController::class, 'reports'])->name('reports.index');

Route::get('settings', [OperationsController::class, 'settings'])->name('settings.index');
Route::put('settings', [OperationsController::class, 'updateSettings'])->name('settings.update');

// Catálogo de serviços adicionais (CRUD completo + activar/desactivar + PDF).
// A rota 'services/report' vem antes do resource para não colidir com 'services/{service}'.
Route::get('services/report', [ServiceController::class, 'report'])->name('services.report');
Route::patch('services/{service}/toggle-status', [ServiceController::class, 'toggleStatus'])
    ->name('services.toggle-status');
Route::resource('services', ServiceController::class);

// Lançamento e gestão de consumos associados às reservas (com PDF).
Route::get('consumptions/report', [ConsumptionController::class, 'report'])->name('consumptions.report');
Route::resource('consumptions', ConsumptionController::class)->only(['index', 'create', 'store', 'destroy']);

// Funcionários (sem eliminação física — usa alternância de estado activo/inactivo + PDF).
Route::get('employees/report', [EmployeeController::class, 'report'])->name('employees.report');
Route::patch('employees/{employee}/toggle-status', [EmployeeController::class, 'toggleStatus'])
    ->name('employees.toggle-status');
Route::resource('employees', EmployeeController::class)->except(['destroy']);

// Contas de acesso opcionais, associadas a um funcionário (com PDF).
Route::get('users/report', [UserController::class, 'report'])->name('users.report');
Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
Route::patch('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
Route::resource('users', UserController::class)->except(['show', 'destroy']);

// Quartos (ligados a room_types por room_type_id; usa desactivação lógica + PDF).
Route::get('rooms/report', [RoomController::class, 'report'])->name('rooms.report');
Route::patch('rooms/{room}/status', [RoomController::class, 'changeStatus'])->name('rooms.status');
Route::patch('rooms/{room}/deactivate', [RoomController::class, 'deactivate'])->name('rooms.deactivate');
Route::resource('rooms', RoomController::class)->except(['destroy']);

// Tipos de quarto (categorias e tarifa base em Kz + PDF).
Route::get('room-types/report', [RoomTypeController::class, 'report'])->name('room-types.report');
Route::patch('room-types/{roomType}/toggle-status', [RoomTypeController::class, 'toggleStatus'])
    ->name('room-types.toggle-status');
Route::resource('room-types', RoomTypeController::class)
    ->parameters(['room-types' => 'roomType']);

// Hóspedes e clientes empresariais (tabela unificada 'guests', com PDF).
Route::get('guests/report', [GuestController::class, 'report'])->name('guests.report');
Route::resource('guests', GuestController::class);
