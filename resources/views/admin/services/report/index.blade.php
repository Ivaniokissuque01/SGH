@extends('admin.reports.pdf.layout')

@section('title', 'Relatório de serviços')
@section('report_title', 'Relatório do catálogo de serviços')

@section('content')
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nome</th>
                <th>Categoria</th>
                <th class="text-right">Preço unitário</th>
                <th>IVA</th>
                <th>Consumos</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($services as $service)
                <tr>
                    <td>{{ $service->service_code }}</td>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->category }}</td>
                    <td class="text-right">{{ number_format((float) $service->unit_price, 2, ',', '.') }} Kz</td>
                    <td>{{ $service->is_taxable ? 'Sim' : 'Isento' }}</td>
                    <td>{{ $service->consumptions_count }}</td>
                    <td>{{ $service->active ? 'Activo' : 'Inactivo' }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Nenhum serviço encontrado.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary">
        <strong>Total:</strong> {{ $totalServices }} ·
        <strong>Activos:</strong> {{ $activeServices }}
    </p>
@endsection
