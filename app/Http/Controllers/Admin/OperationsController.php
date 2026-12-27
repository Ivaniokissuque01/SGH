<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consumption;
use App\Models\Employee;
use App\Models\Guest;
use App\Models\PaymentMethod;
use App\Models\Profile;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Service;
use Illuminate\View\View;

/**
 * Controller provisório para os ecrãs que ainda serão convertidos para CRUD completo
 * nas próximas fases (Reservas, Check-in/Check-out, Pagamentos e Definições).
 */
class OperationsController extends Controller
{
    public function reservations(): View
    {
        return view('admin.reservations.list.index');
    }

    public function checkin(): View
    {
        return view('admin.checkin.list.index');
    }

    public function payments(): View
    {
        return view('admin.payments.list.index', [
            'paymentMethods' => PaymentMethod::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Agrega contagens reais da base de dados para o Centro de Relatórios.
     */
    public function reports(): View
    {
        return view('admin.reports.list.index', [
            'counts' => [
                'rooms' => Room::query()->count(),
                'roomTypes' => RoomType::query()->count(),
                'guests' => Guest::query()->count(),
                'employees' => Employee::query()->count(),
                'services' => Service::query()->count(),
                'consumptions' => Consumption::query()->count(),
                'paymentMethods' => PaymentMethod::query()->count(),
                'profiles' => Profile::query()->count(),
            ],
        ]);
    }

    public function settings(): View
    {
        return view('admin.settings.list.index', [
            'profiles' => Profile::query()->orderBy('name')->get(),
        ]);
    }
}
