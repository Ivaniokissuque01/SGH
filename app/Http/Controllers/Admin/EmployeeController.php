<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $employees = Employee::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.Employees.list.index', compact(
            'employees', 'search'
        ));
    }

    public function create()
    {
        return view('admin.Employees.create.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'admission_date' => 'required|date',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('employees', 'public');
        }

        Employee::create($data);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Funcionário cadastrado com sucesso!');
    }

    public function show(Employee $employee)
    {
        return view('admin.Employees.details.index', compact(
            'employee'
        ));
    }

    public function edit(Employee $employee)
    {
        return view('admin.Employees.edit.index', compact(
            'employee'
        ));
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'admission_date' => 'required|date',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $oldImage = $employee->image;

            $data['image'] = $request->file('image')
                ->store('employees', 'public');

            $employee->update($data);

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        } else {
            unset($data['image']);
            $employee->update($data);
        }

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Funcionário atualizado com sucesso!');
    }

    public function toggleStatus(Employee $employee)
    {
        $employee->update([
            'status' => $employee->status === 'active'
                ? 'inactive'
                : 'active',
        ]);

        return back()->with(
            'success',
            'Estado do funcionário alterado!'
        );
    }

    public function report(Request $request)
    {
        $filters = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $search = $request->input('search');

        $employees = Employee::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when(
                $filters['start_date'] ?? null,
                fn ($query, $startDate) => $query->whereDate(
                    'admission_date',
                    '>=',
                    $startDate
                )
            )
            ->when(
                $filters['end_date'] ?? null,
                fn ($query, $endDate) => $query->whereDate(
                    'admission_date',
                    '<=',
                    $endDate
                )
            )
            ->latest()
            ->get();

        return Pdf::loadView(
            'admin.Employees.report.index',
            compact('employees')
        )->setPaper('a4', 'landscape')
            ->download('relatorio-funcionarios.pdf');
    }
}
