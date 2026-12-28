@extends('admin.reports.pdf.layout')

@section('title', 'Relatório de tipos de quartos')
@section('report_title', 'Relatório de tipos de quartos')

@section('content')
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Capacidade</th>
                <th class="text-right">Preço / noite</th>
                <th>Quartos</th>
                <th>Estado</th>
                <th>Data de registo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($roomTypes as $roomType)
                <tr>
                    <td>{{ $roomType->id }}</td>
                    <td>{{ $roomType->name }}</td>
                    <td>{{ $roomType->capacity }} pessoas</td>
                    <td class="text-right">{{ number_format((float) $roomType->price_per_night, 2, ',', '.') }} Kz</td>
                    <td>{{ $roomType->rooms_count ?? $roomType->rooms()->count() }}</td>
                    <td>{{ $roomType->status ? 'Activo' : 'Inactivo' }}</td>
                    <td>{{ $roomType->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Nenhum tipo de quarto encontrado com os filtros seleccionados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary">
        <strong>Total:</strong> {{ $totalRoomTypes }} ·
        <strong>Activos:</strong> {{ $activeRoomTypes }} ·
        <strong>Inactivos:</strong> {{ $inactiveRoomTypes }}
    </p>
@endsection
