@extends('admin.reports.pdf.layout')

@section('title', 'Relatório de funcionários')
@section('report_title', 'Relatório de funcionários')

@section('content')
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nome completo</th>
                <th>Cargo</th>
                <th>Telefone</th>
                <th>E-mail</th>
                <th>Admissão</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td>{{ $employee->employee_code }}</td>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->role_title ?: '—' }}</td>
                    <td>{{ $employee->phone ?: '—' }}</td>
                    <td>{{ $employee->user?->email ?? 'Sem conta de acesso' }}</td>
                    <td>{{ $employee->admission_date?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $employee->status->label() }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Nenhum funcionário encontrado.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary"><strong>Total de funcionários:</strong> {{ $employees->count() }}</p>
@endsection
