<?php

use App\Http\Controllers\Admin\ConsumptionController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\OperationsController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\ProfileController;
<<<<<<< HEAD
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\ServiceController;
=======
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\ServiceConsumptionController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\RoomController;
>>>>>>> 42bcb412844b9343fbd974fa383b0d1f0bc42935
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas Administrativas (prefixo /admin, nome admin.*)
|--------------------------------------------------------------------------
| Nota: o middleware 'auth' será aplicado na Fase 6, conforme aprovado.
*/

// Painel principal (ainda com KPIs demonstrativos até a Fase 5).
Route::view('/dashboard', 'admin.dashboard.index')->name('dashboard');

// Ecrãs operacionais que serão ligados à base de dados nas próximas fases.
Route::get('reservations', [OperationsController::class, 'reservations'])->name('reservations.index');
Route::get('checkin', [OperationsController::class, 'checkin'])->name('checkin.index');
<<<<<<< HEAD
=======
Route::get('services', [ServiceConsumptionController::class, 'index'])->name('services.index');
Route::post('services/catalog', [ServiceController::class, 'store'])->name('services.store');
Route::post('reservations', [ReservationController::class, 'store'])->name('reservations.store');
Route::resource('service-consumptions', ServiceConsumptionController::class)
    ->except(['index'])
    ->parameters(['service-consumptions' => 'serviceConsumption']);
>>>>>>> 42bcb412844b9343fbd974fa383b0d1f0bc42935
Route::get('payments', [OperationsController::class, 'payments'])->name('payments.index');
Route::get('reports', [OperationsController::class, 'reports'])->name('reports.index');
Route::get('settings', [OperationsController::class, 'settings'])->name('settings.index');

// Catálogo de serviços adicionais (CRUD completo + ativar/desativar + PDF).
// A rota 'services/report' vem antes do resource para não colidir com 'services/{service}'.
Route::get('services/report', [ServiceController::class, 'report'])->name('services.report');
Route::patch('services/{service}/toggle-status', [ServiceController::class, 'toggleStatus'])
    ->name('services.toggle-status');
Route::resource('services', ServiceController::class);

// Lançamento e gestão de consumos associados às reservas (com PDF).
Route::get('consumptions/report', [ConsumptionController::class, 'report'])->name('consumptions.report');
Route::resource('consumptions', ConsumptionController::class)->only(['index', 'create', 'store', 'destroy']);

// Funcionários (sem eliminação física — usa alternância de estado ativo/inativo).
Route::get('employees/report', [EmployeeController::class, 'report'])->name('employees.report');
Route::patch('employees/{employee}/toggle-status', [EmployeeController::class, 'toggleStatus'])
    ->name('employees.toggle-status');
Route::resource('employees', EmployeeController::class)->except(['destroy']);

// Quartos (ligados a room_types por room_type_id; usa desativação lógica).
Route::get('rooms/report', [RoomController::class, 'report'])->name('rooms.report');
Route::patch('rooms/{room}/status', [RoomController::class, 'changeStatus'])->name('rooms.status');
Route::patch('rooms/{room}/deactivate', [RoomController::class, 'deactivate'])->name('rooms.deactivate');
Route::resource('rooms', RoomController::class)->except(['destroy']);

// Tipos de quarto (categorias e tarifa base em Kz).
Route::get('room-types/report', [RoomTypeController::class, 'report'])->name('room-types.report');
Route::patch('room-types/{roomType}/toggle-status', [RoomTypeController::class, 'toggleStatus'])
    ->name('room-types.toggle-status');
Route::resource('room-types', RoomTypeController::class)
    ->parameters(['room-types' => 'roomType']);

// Perfis de acesso e associação de permissões (pivot profile_permissions).
Route::get('profiles/report', [ProfileController::class, 'report'])->name('profiles.report');
Route::resource('profiles', ProfileController::class);

// Métodos de pagamento (com código interno e flag de referência obrigatória).
Route::get('payment-methods/report', [PaymentMethodController::class, 'report'])->name('payment-methods.report');
Route::patch('payment-methods/{paymentMethod}/toggle-status', [PaymentMethodController::class, 'toggleStatus'])
    ->name('payment-methods.toggle-status');
Route::resource('payment-methods', PaymentMethodController::class)
    ->parameters(['payment-methods' => 'paymentMethod']);

// Hóspedes e clientes empresariais (tabela unificada 'guests', substituindo 'clients').
Route::get('guests/report', [GuestController::class, 'report'])->name('guests.report');
Route::resource('guests', GuestController::class);
