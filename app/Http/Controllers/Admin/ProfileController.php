<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProfileRequest;
use App\Http\Requests\Admin\UpdateProfileRequest;
use App\Models\Permission;
use App\Models\Profile;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $filters['search'] = trim($filters['search'] ?? '');

        return view('admin.profiles.list.index', [
            'profiles' => $this->filteredProfiles($filters)
                ->withCount(['permissions', 'users'])
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.profiles.create.index', [
            'permissionsByModule' => Permission::query()->orderBy('module')->orderBy('name')->get()->groupBy('module'),
        ]);
    }

    public function store(StoreProfileRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $permissionIds = $validated['permissions'] ?? [];
        unset($validated['permissions']);
        $validated['slug'] = Str::slug($validated['name']);

        try {
            $profile = Profile::query()->create($validated);
            $profile->permissions()->sync($permissionIds);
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

    public function show(Profile $profile): View
    {
        $profile->load(['permissions' => fn ($query) => $query->orderBy('module')->orderBy('name')]);

        return view('admin.profiles.details.index', compact('profile'));
    }

    public function edit(Profile $profile): View
    {
        $profile->load('permissions');

        return view('admin.profiles.edit.index', [
            'profile' => $profile,
            'permissionsByModule' => Permission::query()->orderBy('module')->orderBy('name')->get()->groupBy('module'),
            'selectedPermissionIds' => $profile->permissions->pluck('id')->all(),
        ]);
    }

    public function update(UpdateProfileRequest $request, Profile $profile): RedirectResponse
    {
        $validated = $request->validated();
        $permissionIds = $validated['permissions'] ?? [];
        unset($validated['permissions']);

        if (
            $profile->slug !== 'administrador'
            && $profile->users()->exists()
            && ! Permission::query()
                ->whereIn('id', $permissionIds)
                ->whereIn('name', array_keys(User::ADMIN_LANDING_ROUTES))
                ->exists()
        ) {
            return back()
                ->withInput()
                ->with('error', 'Mantenha pelo menos uma permissão de acesso para as contas associadas a este perfil.');
        }

        if (! $profile->is_system) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        try {
            $profile->update($validated);
            $profile->permissions()->sync($permissionIds);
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

    public function destroy(Profile $profile): RedirectResponse
    {
        if ($profile->is_system) {
            return back()->with('error', 'Não é possível eliminar um perfil base do sistema.');
        }

        if ($profile->users()->exists()) {
            return back()->with('error', 'Não é possível eliminar um perfil com utilizadores associados.');
        }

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

    public function report(Request $request): Response
    {
        $filters = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);

        $profiles = $this->filteredProfiles($filters)
            ->withCount(['permissions', 'users'])
            ->orderBy('name')
            ->get();

        return Pdf::loadView('admin.profiles.report.index', [
            'profiles' => $profiles,
            'filters' => $filters,
            'generatedAt' => now(),
            'totalProfiles' => $profiles->count(),
            'profilesWithDescription' => $profiles->filter(
                fn (Profile $profile): bool => filled($profile->description),
            )->count(),
        ])
            ->setPaper('a4', 'landscape')
            ->download('relatorio-perfis.pdf');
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
}
