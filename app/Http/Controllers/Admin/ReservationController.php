<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EntityStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReservationSource;
use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            'payment_method_id' => ['nullable', 'required_with:payment_amount', 'integer', 'exists:payment_methods,id'],
            'payment_amount' => ['nullable', 'required_with:payment_method_id', 'numeric', 'decimal:0,2', 'gt:0'],
            'reference' => ['nullable', 'string', 'max:100'],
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
            'payment_method_id.required_with' => 'Seleccione o método do pagamento.',
            'payment_method_id.exists' => 'O método de pagamento seleccionado não existe.',
            'payment_amount.required_with' => 'Indique o montante pago.',
            'payment_amount.numeric' => 'O montante deve ser numérico.',
            'payment_amount.decimal' => 'O montante deve ter no máximo duas casas decimais.',
            'payment_amount.gt' => 'O montante deve ser superior a zero.',
        ]);

        $validated['children'] ??= 0;

        $reservation = DB::transaction(function () use ($validated, $request): Reservation {
            $guest = Guest::query()
                ->whereKey($validated['guest_id'])
                ->lockForUpdate()
                ->first();

            if ($guest === null || $guest->status !== EntityStatus::Active) {
                throw ValidationException::withMessages([
                    'guest_id' => 'Seleccione um hóspede activo para criar a reserva.',
                ]);
            }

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

            $paymentMethod = null;

            if (isset($validated['payment_amount'])) {
                if ((float) $validated['payment_amount'] > $subtotal) {
                    throw ValidationException::withMessages([
                        'payment_amount' => 'O montante não pode exceder o total da reserva.',
                    ]);
                }

                $paymentMethod = PaymentMethod::query()
                    ->whereKey($validated['payment_method_id'])
                    ->where('active', true)
                    ->lockForUpdate()
                    ->first();

                if ($paymentMethod === null) {
                    throw ValidationException::withMessages([
                        'payment_method_id' => 'Seleccione um método de pagamento activo.',
                    ]);
                }

                if ($paymentMethod->requires_reference && empty($validated['reference'])) {
                    throw ValidationException::withMessages([
                        'reference' => 'Este método de pagamento exige uma referência.',
                    ]);
                }
            }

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

            if ($paymentMethod !== null) {
                Payment::query()->create([
                    'reservation_id' => $reservation->id,
                    'payment_method_id' => $paymentMethod->id,
                    'recorded_by' => $request->user()->id,
                    'amount' => $validated['payment_amount'],
                    'reference' => $validated['reference'] ?? null,
                    'status' => PaymentStatus::Paid,
                    'paid_at' => now(),
                ]);
            }

            return $reservation;
        });

        return redirect()->route('admin.reservations.index')
            ->with('success', "Reserva {$reservation->code} criada com sucesso.");
    }
}
