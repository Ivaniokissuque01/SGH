<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Enums\RoomStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\ReservationScheduleService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(ReservationScheduleService $reservationSchedule): View
    {
        $movements = $reservationSchedule->forToday();
        $activeRooms = Room::query()
            ->where('status', '!=', RoomStatus::Inactive->value)
            ->count();
        $availableRooms = Room::query()
            ->where('status', RoomStatus::Available->value)
            ->count();
        $occupiedRooms = Room::query()
            ->where('status', RoomStatus::Occupied->value)
            ->count();
        $occupancyRate = $activeRooms === 0 ? 0 : round(($occupiedRooms / $activeRooms) * 100, 1);
        $chartStart = now()->startOfMonth()->subMonths(5);
        $chartEnd = now();

        $payments = Payment::query()
            ->where('status', PaymentStatus::Paid->value)
            ->whereBetween('paid_at', [$chartStart, $chartEnd])
            ->get(['amount', 'paid_at']);

        $revenueByMonth = $payments
            ->groupBy(fn (Payment $payment): string => $payment->paid_at->format('Y-m'))
            ->map(fn (Collection $monthPayments): float => (float) $monthPayments->sum('amount') / 1_000_000);

        $chartMonths = collect(range(0, 5))
            ->map(fn (int $offset) => $chartStart->copy()->addMonths($offset));

        $occupancyByCategory = RoomType::query()
            ->where('status', true)
            ->withCount([
                'rooms as active_rooms_count' => fn (Builder $query) => $query->where('status', '!=', RoomStatus::Inactive->value),
                'rooms as occupied_rooms_count' => fn (Builder $query) => $query->where('status', RoomStatus::Occupied->value),
            ])
            ->orderBy('name')
            ->get()
            ->map(function (RoomType $roomType): array {
                $total = (int) $roomType->active_rooms_count;
                $occupied = (int) $roomType->occupied_rooms_count;

                return [
                    'name' => $roomType->name,
                    'rate' => number_format((float) $roomType->price_per_night, 2, ',', '.').' Kz / noite',
                    'occupied' => $occupied,
                    'total' => $total,
                    'pct' => $total === 0 ? 0 : (int) round(($occupied / $total) * 100),
                ];
            });

        return view('admin.dashboard.index', [
            'dashboardData' => [
                'occupancyRate' => number_format($occupancyRate, 1, ',', '.').'%',
                'availableRooms' => $availableRooms,
                'totalRooms' => $activeRooms,
                'todayMovements' => $movements['arrivals']->count() + $movements['departures']->count(),
                'checkIns' => $movements['arrivals']->count(),
                'checkOuts' => $movements['departures']->count(),
                'totalIncome' => number_format((float) $payments
                    ->filter(fn (Payment $payment): bool => $payment->paid_at->greaterThanOrEqualTo(now()->startOfMonth()))
                    ->sum('amount'), 2, ',', '.').' Kz',
            ],
            'arrivals' => $movements['arrivals'],
            'departures' => $movements['departures'],
            'inHouse' => $movements['inHouse'],
            'occupancyByCategory' => $occupancyByCategory,
            'occupiedRooms' => $occupiedRooms,
            'totalRooms' => $activeRooms,
            'popularRooms' => Room::query()
                ->with('roomType')
                ->withCount('reservationRooms')
                ->where('status', '!=', RoomStatus::Inactive->value)
                ->orderByDesc('reservation_rooms_count')
                ->orderBy('room_number')
                ->limit(3)
                ->get(),
            'revenueChart' => [
                'labels' => $chartMonths->map(fn ($month): string => $month->format('m/Y'))->all(),
                'values' => $chartMonths->map(fn ($month): float => (float) $revenueByMonth->get($month->format('Y-m'), 0))->all(),
            ],
        ]);
    }
}
