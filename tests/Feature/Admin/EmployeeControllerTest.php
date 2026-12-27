<?php

use App\Enums\EntityStatus;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates an employee with code and validated attributes', function () {
    $response = $this->post(route('admin.employees.store'), [
        'name' => 'Ana Silva',
        'role_title' => 'Recepcionista',
        'phone' => '923000111',
        'email' => 'ana.silva@example.com',
        'admission_date' => '2025-01-15',
        'status' => EntityStatus::Active->value,
    ]);

    $response->assertRedirect(route('admin.employees.index'));

    $employee = Employee::query()->firstOrFail();
    expect($employee->employee_code)->toBe('FUN-001')
        ->and($employee->role_title)->toBe('Recepcionista')
        ->and($employee->status)->toBe(EntityStatus::Active);
});

it('generates the report for the selected admission date range using lowercase view', function () {
    Employee::query()->create([
        'name' => 'Antes',
        'phone' => '923000111',
        'admission_date' => '2025-01-09',
        'status' => EntityStatus::Active,
    ]);
    $firstDay = Employee::query()->create([
        'name' => 'Início',
        'phone' => '923000112',
        'admission_date' => '2025-01-10',
        'status' => EntityStatus::Active,
    ]);
    $lastDay = Employee::query()->create([
        'name' => 'Fim',
        'phone' => '923000113',
        'admission_date' => '2025-01-20',
        'status' => EntityStatus::Active,
    ]);

    $pdf = Mockery::mock(Barryvdh\DomPDF\PDF::class);
    $pdf->shouldReceive('setPaper')->once()->with('a4', 'landscape')->andReturnSelf();
    $pdf->shouldReceive('download')->once()->with('relatorio-funcionarios.pdf')->andReturn(response('PDF', 200, ['Content-Type' => 'application/pdf']));

    $viewName = null;
    $reportedEmployeeIds = [];
    Pdf::shouldReceive('loadView')
        ->once()
        ->withArgs(function (string $view, array $data) use (&$viewName, &$reportedEmployeeIds): bool {
            $viewName = $view;
            $reportedEmployeeIds = $data['employees']->modelKeys();
            sort($reportedEmployeeIds);

            return true;
        })
        ->andReturn($pdf);

    $this->get(route('admin.employees.report', [
        'start_date' => '2025-01-10',
        'end_date' => '2025-01-20',
    ]))->assertOk();

    expect($viewName)->toBe('admin.employees.report.index')
        ->and($reportedEmployeeIds)->toBe(collect([$firstDay->id, $lastDay->id])->sort()->values()->all());
});

it('rejects a report end date before its start date', function () {
    $this->get(route('admin.employees.report', [
        'start_date' => '2025-01-20',
        'end_date' => '2025-01-10',
    ]))->assertSessionHasErrors('end_date');
});

it('renders a PDF report when only an end date is provided', function () {
    $response = $this->get(route('admin.employees.report', [
        'end_date' => '2025-01-30',
    ]));

    $response->assertOk()
        ->assertHeader('content-type', 'application/pdf');
    expect($response->getContent())->toStartWith('%PDF');
});
