@extends('admin.reports.pdf.layout')

@section('title', 'Relatório de métodos de pagamento')
@section('report_title', 'Relatório de métodos de pagamento')

@section('content')
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Código</th>
                <th>Exige referência</th>
                <th>Estado</th>
                <th>Data de registo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($paymentMethods as $method)
                <tr>
                    <td>{{ $method->id }}</td>
                    <td>{{ $method->name }}</td>
                    <td>{{ $method->code ?: '—' }}</td>
                    <td>{{ $method->requires_reference ? 'Sim' : 'Não' }}</td>
                    <td>{{ $method->active ? 'Activo' : 'Inactivo' }}</td>
                    <td>{{ $method->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Nenhum método de pagamento encontrado com os filtros seleccionados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary">
        <strong>Total:</strong> {{ $totalPaymentMethods }} ·
        <strong>Activos:</strong> {{ $activePaymentMethods }} ·
        <strong>Inactivos:</strong> {{ $inactivePaymentMethods }}
    </p>
@endsection
