<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class GuestController extends Controller
{
    /**
     * Display guests with optional search and filters.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'document_type' => ['nullable', Rule::in(Guest::DOCUMENT_TYPES)],
            'nationality' => ['nullable', 'string', 'max:100'],
        ], $this->validationMessages());

        $filters['search'] = trim($filters['search'] ?? '');
        $filters['nationality'] = trim($filters['nationality'] ?? '');

        return view('admin.guests.list.index', [
            'guests' => $this->filteredGuests($filters)
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
            'documentTypes' => Guest::DOCUMENT_TYPES,
            'nationalities' => Guest::query()
                ->distinct()
                ->orderBy('nationality')
                ->pluck('nationality'),
        ]);
    }

    /**
     * Show the guest registration form.
     */
    public function create(): View
    {
        return view('admin.guests.create.index', [
            'documentTypes' => Guest::DOCUMENT_TYPES,
        ]);
    }

    /**
     * Store a newly registered guest.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->guestRules(), $this->validationMessages());

        try {
            Guest::query()->create($validated);
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao processar a operação.');
        }

        return redirect()
            ->route('admin.guests.index')
            ->with('success', 'Hóspede cadastrado com sucesso.');
    }

    /**
     * Display a guest's details.
     */
    public function show(Guest $guest): View
    {
        return view('admin.guests.details.index', compact('guest'));
    }

    /**
     * Show the guest edit form.
     */
    public function edit(Guest $guest): View
    {
        return view('admin.guests.edit.index', [
            'guest' => $guest,
            'documentTypes' => Guest::DOCUMENT_TYPES,
        ]);
    }

    /**
     * Update a guest.
     */
    public function update(Request $request, Guest $guest): RedirectResponse
    {
        $validated = $request->validate(
            $this->guestRules($guest),
            $this->validationMessages(),
        );

        try {
            $guest->update($validated);
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao processar a operação.');
        }

        return redirect()
            ->route('admin.guests.show', $guest)
            ->with('success', 'Hóspede actualizado com sucesso.');
    }

    /**
     * Delete a guest.
     */
    public function destroy(Guest $guest): RedirectResponse
    {
        try {
            $guest->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'Erro ao processar a operação.');
        }

        return redirect()
            ->route('admin.guests.index')
            ->with('success', 'Hóspede eliminado com sucesso.');
    }

    /**
     * Display a filtered guest report.
     */
    public function report(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'document_type' => ['nullable', Rule::in(Guest::DOCUMENT_TYPES)],
            'nationality' => ['nullable', 'string', 'max:100'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d'],
        ], $this->validationMessages());

        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;

        if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
            throw ValidationException::withMessages([
                'end_date' => 'A data final deve ser igual ou posterior à data inicial.',
            ]);
        }

        $guests = $this->filteredGuests($filters)
            ->orderBy('name')
            ->get();

        return view('admin.guests.report.index', [
            'guests' => $guests,
            'filters' => $filters,
            'generatedAt' => now(),
            'totalGuests' => $guests->count(),
            'nationalitiesCount' => $guests->pluck('nationality')->unique()->count(),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function guestRules(?Guest $guest = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'document_type' => ['required', 'string', 'max:50', Rule::in(Guest::DOCUMENT_TYPES)],
            'document_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('guests', 'document_number')->ignore($guest),
            ],
            'phone' => ['required', 'string', 'max:30'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('guests', 'email')->ignore($guest),
            ],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'nationality' => ['required', 'string', 'max:100'],
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function filteredGuests(array $filters): Builder
    {
        $search = trim($filters['search'] ?? '');
        $documentType = $filters['document_type'] ?? null;
        $nationality = trim($filters['nationality'] ?? '');

        return Guest::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('document_number', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($documentType !== null && $documentType !== '', function (Builder $query) use ($documentType): void {
                $query->where('document_type', $documentType);
            })
            ->when($nationality !== '', function (Builder $query) use ($nationality): void {
                $query->where('nationality', 'like', "%{$nationality}%");
            })
            ->when($filters['start_date'] ?? null, function (Builder $query, string $startDate): void {
                $query->whereDate('created_at', '>=', $startDate);
            })
            ->when($filters['end_date'] ?? null, function (Builder $query, string $endDate): void {
                $query->whereDate('created_at', '<=', $endDate);
            });
    }

    /**
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'name.required' => 'O nome completo do hóspede é obrigatório.',
            'name.string' => 'O nome completo deve ser um texto.',
            'name.max' => 'O nome completo não pode exceder 255 caracteres.',
            'document_type.required' => 'O tipo de documento é obrigatório.',
            'document_type.in' => 'O tipo de documento seleccionado é inválido.',
            'document_number.required' => 'O número do documento é obrigatório.',
            'document_number.string' => 'O número do documento deve ser um texto.',
            'document_number.max' => 'O número do documento não pode exceder 100 caracteres.',
            'document_number.unique' => 'Já existe um hóspede registado com este documento.',
            'phone.required' => 'O telefone é obrigatório.',
            'phone.string' => 'O telefone deve ser um texto.',
            'phone.max' => 'O telefone não pode exceder 30 caracteres.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Indique um endereço de e-mail válido.',
            'email.max' => 'O e-mail não pode exceder 255 caracteres.',
            'email.unique' => 'Já existe um hóspede registado com este e-mail.',
            'birth_date.required' => 'A data de nascimento é obrigatória.',
            'birth_date.date' => 'A data de nascimento é inválida.',
            'birth_date.before_or_equal' => 'A data de nascimento não pode ser futura.',
            'nationality.required' => 'A nacionalidade é obrigatória.',
            'nationality.string' => 'A nacionalidade deve ser um texto.',
            'nationality.max' => 'A nacionalidade não pode exceder 100 caracteres.',
            'search.string' => 'A pesquisa deve ser um texto.',
            'search.max' => 'A pesquisa não pode exceder 255 caracteres.',
            'start_date.date_format' => 'A data inicial é inválida.',
            'end_date.date_format' => 'A data final é inválida.',
        ];
    }
}
