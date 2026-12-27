<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ReservationScheduleService
{
    /**
     * @return array{
     *     arrivals: Collection<int, array<string, string>>,
     *     departures: Collection<int, array<string, string>>,
     *     inHouse: Collection<int, array<string, string>>
     * }
     */
    public function forToday(): array
    {
        $today = now()->toDateString();
        $settings = Setting::query()
            ->whereIn('key', ['operations.check_in_time', 'operations.check_out_time'])
            ->pluck('value', 'key');

        $arrivals = $this->reservationQuery()
            ->whereDate('check_in_date', $today)
            ->whereIn('status', [ReservationStatus::Pending->value, ReservationStatus::Confirmed->value])
            ->orderBy('check_in_date')
            ->orderBy('id')
            ->get()
            ->map(fn (Reservation $reservation): array => $this->toMovementRow(
                $reservation,
                (string) $settings->get('operations.check_in_time', '14:00'),
                'arrival',
            ));

        $departures = $this->reservationQuery()
            ->whereDate('check_out_date', $today)
            ->where('status', ReservationStatus::CheckedIn->value)
            ->orderBy('check_out_date')
            ->orderBy('id')
            ->get()
            ->map(fn (Reservation $reservation): array => $this->toMovementRow(
                $reservation,
                (string) $settings->get('operations.check_out_time', '12:00'),
                'departure',
            ));

        $inHouse = $this->reservationQuery()
            ->where('status', ReservationStatus::CheckedIn->value)
            ->whereDate('check_in_date', '<=', $today)
            ->whereDate('check_out_date', '>', $today)
            ->orderBy('check_out_date')
            ->orderBy('id')
            ->get()
            ->map(fn (Reservation $reservation): array => $this->toMovementRow(
                $reservation,
                'Até '.$reservation->check_out_date->format('d/m'),
                'in_house',
            ));

        return [
            'arrivals' => $arrivals,
            'departures' => $departures,
            'inHouse' => $inHouse,
        ];
    }

    private function reservationQuery(): Builder
    {
        return Reservation::query()
            ->with([
                'guest:id,name,company_name,document_number,guest_code',
                'reservationRooms.room.roomType',
            ])
            ->withSum([
                'payments as paid_amount' => fn (Builder $query) => $query->where('status', PaymentStatus::Paid->value),
            ], 'amount');
    }

    /**
     * @return array<string, string>
     */
    private function toMovementRow(Reservation $reservation, string $time, string $kind): array
    {
        $guest = $reservation->guest;
        $rooms = $reservation->reservationRooms
            ->pluck('room.room_number')
            ->filter()
            ->join(', ');
        $roomTypes = $reservation->reservationRooms
            ->pluck('room.roomType.name')
            ->filter()
            ->unique()
            ->join(', ');
        $balance = max(0, (float) $reservation->total_amount - (float) ($reservation->paid_amount ?? 0));

        return [
            'code' => (string) $reservation->code,
            'guest' => (string) ($guest?->company_name ?: $guest?->name ?: '—'),
            'document' => (string) ($guest?->document_number ?: $guest?->guest_code ?: '—'),
            'room' => $rooms !== '' ? $rooms : '—',
            'room_type' => $roomTypes !== '' ? $roomTypes : '—',
            'time' => $time,
            'amount' => $this->formatAmount($kind === 'arrival' ? (float) $reservation->total_amount : $balance),
            'balance' => $this->formatAmount($balance),
            'status' => match ($kind) {
                'arrival' => $reservation->status->label(),
                'departure' => $balance <= 0 ? 'Liquidado' : 'Saldo pendente',
                default => $reservation->status->label(),
            },
            'status_value' => $reservation->status->value,
        ];
    }

    private function formatAmount(float $amount): string
    {
        return number_format($amount, 2, ',', '.').' Kz';
    }
}
