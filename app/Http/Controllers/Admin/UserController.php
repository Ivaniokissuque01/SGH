<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EntityStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Employee;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $users = User::query()
            ->with('employee:id,employee_code,name,role_title')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('email', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhereHas('employee', fn (Builder $employeeQuery) => $employeeQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('employee_code', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.list.index', compact('users', 'search'));
    }

    public function create(Request $request): View
    {
        return view('admin.users.create.index', [
            'employees' => Employee::query()
                ->where('status', EntityStatus::Active->value)
                ->whereDoesntHave('user')
                ->orderBy('name')
                ->get(),
            'selectedEmployeeId' => $request->integer('employee_id') ?: null,
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if (
            ($validated['employee_id'] ?? null) !== null
            && Employee::query()
                ->whereKey($validated['employee_id'])
                ->where('status', EntityStatus::Inactive->value)
                ->exists()
        ) {
            return back()->withInput()->withErrors([
                'employee_id' => 'Não é possível associar uma conta a um funcionário inactivo.',
            ]);
        }

        $temporaryPassword = Str::random(32);
        $user = User::query()->create([
            'employee_id' => $validated['employee_id'] ?? null,
            'name' => ($validated['employee_id'] ?? null) === null ? $validated['name'] : null,
            'email' => mb_strtolower(trim($validated['email'])),
            'password' => $temporaryPassword,
            'is_active' => true,
            'password_change_required' => true,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Conta {$user->email} criada. Entregue a senha temporária ao utilizador.")
            ->with('temporary_password', $temporaryPassword);
    }

    public function edit(User $user): View
    {
        $employees = Employee::query()
            ->where(function (Builder $query) use ($user): void {
                $query->where('status', EntityStatus::Active->value);

                if ($user->employee_id !== null) {
                    $query->orWhereKey($user->employee_id);
                }
            })
            ->where(function (Builder $query) use ($user): void {
                $query->whereDoesntHave('user');

                if ($user->employee_id !== null) {
                    $query->orWhereKey($user->employee_id);
                }
            })
            ->orderBy('name')
            ->get();

        return view('admin.users.edit.index', [
            'user' => $user,
            'employees' => $employees,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        if (
            ($validated['employee_id'] ?? null) !== null
            && (int) $validated['employee_id'] !== (int) $user->employee_id
            && Employee::query()
                ->whereKey($validated['employee_id'])
                ->where('status', EntityStatus::Inactive->value)
                ->exists()
        ) {
            return back()->withInput()->withErrors([
                'employee_id' => 'Não é possível associar uma conta a um funcionário inactivo.',
            ]);
        }

        $linkedEmployeeIsInactive = $user->employee?->status === EntityStatus::Inactive;

        $user->update([
            'employee_id' => $validated['employee_id'] ?? null,
            'name' => ($validated['employee_id'] ?? null) === null ? $validated['name'] : null,
            'email' => mb_strtolower(trim($validated['email'])),
            'is_active' => $linkedEmployeeIsInactive ? false : $user->is_active,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Conta de acesso actualizada.');
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'Não pode desactivar a sua própria conta.');
        }

        if (! $user->is_active && $user->employee?->status === EntityStatus::Inactive) {
            return back()->with('error', 'Reactive primeiro o funcionário antes de activar a conta de acesso.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'Estado da conta de acesso alterado.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'Use a opção de alteração da sua própria palavra-passe.');
        }

        $temporaryPassword = Str::random(32);
        $user->update([
            'password' => $temporaryPassword,
            'password_change_required' => true,
        ]);

        return back()
            ->with('success', "Senha temporária criada para {$user->email}.")
            ->with('temporary_password', $temporaryPassword);
    }

    public function report(Request $request): Response
    {
        $search = trim((string) $request->input('search', ''));

        $users = User::query()
            ->with('employee:id,employee_code,name,role_title')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('email', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhereHas('employee', fn (Builder $employeeQuery) => $employeeQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('employee_code', 'like', "%{$search}%"));
                });
            })
            ->orderBy('email')
            ->get();

        return Pdf::loadView('admin.users.report.index', [
            'users' => $users,
            'activeCount' => $users->where('is_active', true)->count(),
            'inactiveCount' => $users->where('is_active', false)->count(),
            'search' => $search,
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'landscape')
            ->download('relatorio-contas-acesso.pdf');
    }
}
