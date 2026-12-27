<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('reservations', 'code')],
            'guest_id' => ['required', 'integer', 'exists:guests,id'],
        ], [
            'code.required' => 'O código da reserva é obrigatório.',
            'code.unique' => 'Já existe uma reserva com este código.',
            'guest_id.required' => 'O hóspede da reserva é obrigatório.',
            'guest_id.exists' => 'O hóspede seleccionado não existe.',
        ]);

        try {
            Reservation::query()->create($validated);
        } catch (QueryException $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Erro ao registar a reserva.');
        }

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Reserva registada para associação de consumos.');
    }
}
