<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display profiles with optional search.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ], $this->validationMessages());

        $filters['search'] = trim($filters['search'] ?? '');

        return view('admin.profiles.list.index', [
            'profiles' => $this->filteredProfiles($filters)
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
        ]);
    }

    /**
     * Show the profile registration form.
     */
    public function create(): View
    {
        return view('admin.profiles.create.index');
    }

    /**
     * Store a newly registered profile.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->profileRules(), $this->validationMessages());

        try {
            Profile::query()->create($validated);
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao processar a operação.');
        }

        return redirect()
            ->route('admin.profiles.index')
            ->with('success', 'Perfil cadastrado com sucesso.');
    }

    /**
     * Display a profile's details.
     */
    public function show(Profile $profile): View
    {
        return view('admin.profiles.details.index', compact('profile'));
    }

    /**
     * Show the profile edit form.
     */
    public function edit(Profile $profile): View
    {
        return view('admin.profiles.edit.index', compact('profile'));
    }

    /**
     * Update a profile.
     */
    public function update(Request $request, Profile $profile): RedirectResponse
    {
        $validated = $request->validate(
            $this->profileRules($profile),
            $this->validationMessages(),
        );

        try {
            $profile->update($validated);
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao processar a operação.');
        }

        return redirect()
            ->route('admin.profiles.show', $profile)
            ->with('success', 'Perfil actualizado com sucesso.');
    }

    /**
     * Delete a profile.
     */
    public function destroy(Profile $profile): RedirectResponse
    {
        try {
            $profile->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'Erro ao processar a operação.');
        }

        return redirect()
            ->route('admin.profiles.index')
            ->with('success', 'Perfil eliminado com sucesso.');
    }

    /**
     * Display a filtered profile report.
     */
    public function report(Request $request): View
    {
        $filters = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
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

        $profiles = $this->filteredProfiles($filters)
            ->orderBy('name')
            ->get();

        return view('admin.profiles.report.index', [
            'profiles' => $profiles,
            'filters' => $filters,
            'generatedAt' => now(),
            'totalProfiles' => $profiles->count(),
            'profilesWithDescription' => $profiles->filter(
                fn (Profile $profile): bool => filled($profile->description),
            )->count(),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function profileRules(?Profile $profile = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('profiles', 'name')->ignore($profile),
            ],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function filteredProfiles(array $filters): Builder
    {
        $search = trim($filters['search'] ?? '');
        $name = trim($filters['name'] ?? '');

        return Profile::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($name !== '', function (Builder $query) use ($name): void {
                $query->where('name', 'like', "%{$name}%");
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
            'name.required' => 'O nome do perfil é obrigatório.',
            'name.string' => 'O nome do perfil deve ser um texto.',
            'name.max' => 'O nome do perfil não pode exceder 255 caracteres.',
            'name.unique' => 'Já existe um perfil com este nome.',
            'description.string' => 'A descrição deve ser um texto.',
            'description.max' => 'A descrição não pode exceder 5000 caracteres.',
            'search.string' => 'A pesquisa deve ser um texto.',
            'search.max' => 'A pesquisa não pode exceder 255 caracteres.',
            'start_date.date_format' => 'A data inicial é inválida.',
            'end_date.date_format' => 'A data final é inválida.',
        ];
    }
}
