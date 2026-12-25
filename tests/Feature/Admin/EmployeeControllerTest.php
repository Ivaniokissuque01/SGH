<?php

use App\Models\Employee;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates an employee with the validated attributes', function () {
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->post(route('admin.employees.store'), [
        'name' => 'Ana Silva',
        'phone' => '923000111',
        'admission_date' => '2025-01-15',
        'status' => 'active',
    ]);

    $response->assertRedirect(route('admin.employees.index'));
    $this->assertDatabaseHas('employees', [
        'name' => 'Ana Silva',
        'admission_date' => '2025-01-15 00:00:00',
    ]);
});

it('generates the report for the selected admission date range', function () {
    $this->actingAs(User::factory()->admin()->create());

    $beforeRange = Employee::create([
        'name' => 'Antes',
        'phone' => '923000111',
        'admission_date' => '2025-01-09',
        'status' => 'active',
    ]);
    $firstDay = Employee::create([
        'name' => 'Início',
        'phone' => '923000112',
        'admission_date' => '2025-01-10',
        'status' => 'active',
    ]);
    $lastDay = Employee::create([
        'name' => 'Fim',
        'phone' => '923000113',
        'admission_date' => '2025-01-20',
        'status' => 'active',
    ]);
    $afterRange = Employee::create([
        'name' => 'Depois',
        'phone' => '923000114',
        'admission_date' => '2025-01-21',
        'status' => 'active',
    ]);

    $pdf = Mockery::mock(Barryvdh\DomPDF\PDF::class);
    $pdf->shouldReceive('setPaper')
        ->once()
        ->with('a4', 'landscape')
        ->andReturnSelf();
    $pdf->shouldReceive('download')
        ->once()
        ->with('relatorio-funcionarios.pdf')
        ->andReturn(response('PDF', 200, ['Content-Type' => 'application/pdf']));

    $viewName = null;
    $reportedEmployeeIds = [];
    Pdf::shouldReceive('loadView')
        ->once()
        ->withArgs(function (string $view, array $data) use (&$viewName, &$reportedEmployeeIds) {
            $viewName = $view;
            $reportedEmployeeIds = $data['employees']->modelKeys();
            sort($reportedEmployeeIds);

            return true;
        })
        ->andReturn($pdf);

    $response = $this->get(route('admin.employees.report', [
        'start_date' => '2025-01-10',
        'end_date' => '2025-01-20',
    ]));

    $response->assertOk();
    expect($viewName)->toBe('admin.Employees.report.index');
    expect($reportedEmployeeIds)->toBe(collect([$firstDay->id, $lastDay->id])->sort()->values()->all());
    expect($reportedEmployeeIds)->not->toContain($beforeRange->id);
    expect($reportedEmployeeIds)->not->toContain($afterRange->id);
});

it('rejects a report end date before its start date', function () {
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->get(route('admin.employees.report', [
        'start_date' => '2025-01-20',
        'end_date' => '2025-01-10',
    ]));

    $response->assertSessionHasErrors('end_date');
});

it('renders a PDF report when only an end date is provided', function () {
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->get(route('admin.employees.report', [
        'end_date' => '2025-01-30',
    ]));

    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
    expect($response->getContent())->toStartWith('%PDF');
});
