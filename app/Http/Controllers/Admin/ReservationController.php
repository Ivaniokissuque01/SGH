<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationSource;
use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:30', Rule::unique('reservations', 'code')],
            'guest_id' => ['required', 'integer', 'exists:guests,id'],
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'check_in_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date_format:Y-m-d', 'after:check_in_date'],
            'adults' => ['required', 'integer', 'min:1', 'max:20'],
            'children' => ['nullable', 'integer', 'min:0', 'max:20'],
        ], [
            'code.unique' => 'Já existe uma reserva com este código.',
            'guest_id.required' => 'O hóspede da reserva é obrigatório.',
            'guest_id.exists' => 'O hóspede seleccionado não existe.',
            'room_id.required' => 'O quarto é obrigatório.',
            'room_id.exists' => 'O quarto seleccionado não existe.',
            'check_in_date.required' => 'A data de check-in é obrigatória.',
            'check_in_date.after_or_equal' => 'O check-in não pode ser anterior a hoje.',
            'check_out_date.required' => 'A data de check-out é obrigatória.',
            'check_out_date.after' => 'O check-out deve ser posterior ao check-in.',
            'adults.required' => 'Indique pelo menos um adulto.',
        ]);

        $validated['children'] ??= 0;

        $reservation = DB::transaction(function () use ($validated): Reservation {
            $room = Room::query()
                ->with('roomType')
                ->lockForUpdate()
                ->findOrFail($validated['room_id']);

            if ($room->status !== RoomStatus::Available) {
                throw ValidationException::withMessages([
                    'room_id' => 'O quarto seleccionado não está disponível.',
                ]);
            }

            if ($room->capacity < $validated['adults'] + $validated['children']) {
                throw ValidationException::withMessages([
                    'adults' => 'O número de hóspedes excede a capacidade do quarto.',
                ]);
            }

            $hasConflictingReservation = $room->reservationRooms()
                ->where('check_in_date', '<', $validated['check_out_date'])
                ->where('check_out_date', '>', $validated['check_in_date'])
                ->whereHas('reservation', fn (Builder $query) => $query->whereNotIn('status', [
                    ReservationStatus::Cancelled->value,
                    ReservationStatus::NoShow->value,
                ]))
                ->exists();

            if ($hasConflictingReservation) {
                throw ValidationException::withMessages([
                    'room_id' => 'O quarto já está reservado para as datas seleccionadas.',
                ]);
            }

            $checkIn = new \DateTimeImmutable($validated['check_in_date']);
            $checkOut = new \DateTimeImmutable($validated['check_out_date']);
            $nights = $checkIn->diff($checkOut)->days;
            $nightlyRate = (float) $room->effective_price;
            $subtotal = $nights * $nightlyRate;

            $reservation = Reservation::query()->create([
                'code' => $validated['code'] ?? null,
                'guest_id' => $validated['guest_id'],
                'check_in_date' => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'total_amount' => $subtotal,
                'status' => ReservationStatus::Confirmed,
                'source' => ReservationSource::Reception,
            ]);

            $reservation->reservationRooms()->create([
                'room_id' => $room->id,
                'check_in_date' => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'adults' => $validated['adults'],
                'children' => $validated['children'],
                'nightly_rate' => $nightlyRate,
                'subtotal_amount' => $subtotal,
                'status' => ReservationStatus::Confirmed,
            ]);

            return $reservation;
        });

        return redirect()->route('admin.reservations.index')
            ->with('success', "Reserva {$reservation->code} criada com sucesso.");
    }

    public function report(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', Rule::in(ReservationStatus::values())],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);

        $search = trim($filters['search'] ?? '');

        $reservations = Reservation::query()
            ->with(['guest', 'reservationRooms.room.roomType'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('reservation_code', 'like', "%{$search}%")
                        ->orWhereHas('guest', fn (Builder $q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('reservationRooms.room', fn (Builder $q) => $q->where('room_number', 'like', "%{$search}%"));
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['start_date'] ?? null, fn (Builder $query, string $startDate) => $query->whereDate('check_in_date', '>=', $startDate))
            ->when($filters['end_date'] ?? null, fn (Builder $query, string $endDate) => $query->whereDate('check_in_date', '<=', $endDate))
            ->orderByDesc('check_in_date')
            ->orderByDesc('id')
            ->get();

        return Pdf::loadView('admin.reservations.report.index', [
            'reservations' => $reservations,
            'totalAmount' => (float) $reservations->sum('total_amount'),
            'filters' => $filters,
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'landscape')
            ->download('relatorio-reservas.pdf');
    }
}
