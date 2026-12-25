<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Guest;
use App\Models\PaymentMethod;
use App\Models\Profile;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\View\View;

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

    public function services(): View
    {
        return view('admin.services.list.index');
    }

    public function payments(): View
    {
        return view('admin.payments.list.index', [
            'paymentMethods' => PaymentMethod::query()->orderBy('name')->get(),
        ]);
    }

    public function reports(): View
    {
        return view('admin.reports.list.index', [
            'counts' => [
                'rooms' => Room::query()->count(),
                'roomTypes' => RoomType::query()->count(),
                'guests' => Guest::query()->count(),
                'employees' => Employee::query()->count(),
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
