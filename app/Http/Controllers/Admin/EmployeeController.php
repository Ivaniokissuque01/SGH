<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EntityStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEmployeeRequest;
use App\Http\Requests\Admin\UpdateEmployeeRequest;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $employees = Employee::query()
            ->with('user:id,employee_id,email')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('employee_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('role_title', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('user', fn (Builder $userQuery) => $userQuery->where('email', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.employees.list.index', compact('employees', 'search'));
    }

    public function create(): View
    {
        return view('admin.employees.create.index', [
            'statuses' => EntityStatus::cases(),
        ]);
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('employees', 'public');
        }

        Employee::query()->create($data);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Funcionário cadastrado com sucesso!');
    }

    public function show(Employee $employee): View
    {
        $employee->load('user:id,employee_id,email');

        return view('admin.employees.details.index', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        $employee->load('user:id,employee_id,email');

        return view('admin.employees.edit.index', [
            'employee' => $employee,
            'statuses' => EntityStatus::cases(),
        ]);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $data = $request->validated();
        $newImageWasUploaded = $request->hasFile('image');
        $oldImage = $employee->image;

        if ($newImageWasUploaded) {
            $data['image'] = $request->file('image')->store('employees', 'public');
        } else {
            unset($data['image']);
        }

        DB::transaction(function () use ($data, $employee): void {
            $employee->update($data);

            if ($employee->status === EntityStatus::Inactive) {
                $employee->user()->update(['is_active' => false]);
            }
        });

        if ($newImageWasUploaded && $oldImage !== null) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Funcionário atualizado com sucesso!');
    }

    public function toggleStatus(Employee $employee): RedirectResponse
    {
        $newStatus = $employee->status === EntityStatus::Active
            ? EntityStatus::Inactive
            : EntityStatus::Active;

        DB::transaction(function () use ($employee, $newStatus): void {
            $employee->update(['status' => $newStatus]);

            if ($newStatus === EntityStatus::Inactive) {
                $employee->user()->update(['is_active' => false]);
            }
        });

        return back()->with('success', 'Estado do funcionário alterado!');
    }

    public function report(Request $request): Response
    {
        $filters = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);

        $search = trim((string) $request->input('search', ''));

        $employees = Employee::query()
            ->with('user:id,employee_id,email')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('employee_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('user', fn (Builder $userQuery) => $userQuery->where('email', 'like', "%{$search}%"));
                });
            })
            ->when($filters['start_date'] ?? null, fn (Builder $query, string $startDate) => $query->whereDate('admission_date', '>=', $startDate))
            ->when($filters['end_date'] ?? null, fn (Builder $query, string $endDate) => $query->whereDate('admission_date', '<=', $endDate))
            ->latest()
            ->get();

        return Pdf::loadView('admin.employees.report.index', [
            'employees' => $employees,
            'filters' => $filters,
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'landscape')
            ->download('relatorio-funcionarios.pdf');
    }
}
