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
            'code.required' => 'O cÃ³digo da reserva Ã© obrigatÃ³rio.',
            'code.unique' => 'JÃ¡ existe uma reserva com este cÃ³digo.',
            'guest_id.required' => 'O hÃ³spede da reserva Ã© obrigatÃ³rio.',
            'guest_id.exists' => 'O hÃ³spede seleccionado nÃ£o existe.',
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
