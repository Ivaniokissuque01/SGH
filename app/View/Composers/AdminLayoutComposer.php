<?php

namespace App\View\Composers;

use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Models\Guest;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\Setting;
use Illuminate\View\View;

class AdminLayoutComposer
{
    public function compose(View $view): void
    {
        $settings = Setting::query()->pluck('value', 'key');
        $currency = (string) $settings->get('hotel.currency', 'AOA');
        $hotelSettings = [
            'name' => $settings->get('hotel.name', 'Hotel Miradouro'),
            'address' => $settings->get('hotel.address', 'Avenida 4 de Fevereiro, Marginal de Luanda, Angola'),
            'currency' => $currency,
            'currency_label' => $currency === 'AOA' ? 'Kz (AOA)' : $currency,
            'check_in_time' => $settings->get('operations.check_in_time', '14:00'),
            'check_out_time' => $settings->get('operations.check_out_time', '12:00'),
        ];
        $user = auth()->user();
        $headerNotifications = collect();
        $commandPaletteRecords = collect();

        if ($user?->hasPermission('stays.manage')) {
            $arrivals = Reservation::query()
                ->with('guest:id,name,company_name')
                ->whereDate('check_in_date', today())
                ->whereIn('status', [ReservationStatus::Pending->value, ReservationStatus::Confirmed->value])
                ->orderBy('check_in_date')
                ->limit(3)
                ->get();

            foreach ($arrivals as $reservation) {
                $headerNotifications->push([
                    'title' => 'Chegada prevista · '.($reservation->guest?->company_name ?: $reservation->guest?->name ?: 'Hóspede'),
                    'description' => $reservation->code.' · '.$reservation->check_in_date->format('d/m/Y'),
                    'url' => route('admin.checkin.index'),
                ]);
            }
        }

        if ($user?->hasPermission('payments.manage')) {
            $recentPayments = Payment::query()
                ->with(['reservation.guest', 'paymentMethod'])
                ->where('status', PaymentStatus::Paid->value)
                ->whereDate('paid_at', today())
                ->latest('paid_at')
                ->limit(3)
                ->get();

            foreach ($recentPayments as $payment) {
                $headerNotifications->push([
                    'title' => 'Pagamento registado · '.($payment->reservation?->guest?->name ?? 'Hóspede'),
                    'description' => number_format((float) $payment->amount, 2, ',', '.').' Kz · '.($payment->paymentMethod?->name ?? 'Método'),
                    'url' => route('admin.payments.index'),
                ]);
            }
        }

        if ($user?->hasPermission('rooms.manage')) {
            $rooms = Room::query()
                ->with('roomType')
                ->where('status', '!=', RoomStatus::Inactive->value)
                ->latest()
                ->limit(5)
                ->get();

            foreach ($rooms as $room) {
                $commandPaletteRecords->push([
                    'title' => 'Quarto '.$room->room_number,
                    'subtitle' => $room->status->label().' · '.($room->roomType?->name ?? 'Sem categoria'),
                    'category' => 'Quarto',
                    'url' => route('admin.rooms.show', $room),
                ]);
            }
        }

        if ($user?->hasPermission('guests.manage')) {
            $guests = Guest::query()->latest()->limit(5)->get();

            foreach ($guests as $guest) {
                $commandPaletteRecords->push([
                    'title' => $guest->company_name ?: $guest->name,
                    'subtitle' => 'Hóspede · '.$guest->guest_code,
                    'category' => 'Hóspede',
                    'url' => route('admin.guests.show', $guest),
                ]);
            }
        }

        $view->with([
            'hotelSettings' => $hotelSettings,
            'headerNotifications' => $headerNotifications,
            'canViewHeaderNotifications' => $user?->hasPermission('stays.manage')
                || $user?->hasPermission('payments.manage'),
            'commandPaletteRecords' => $commandPaletteRecords,
        ]);
    }
}
