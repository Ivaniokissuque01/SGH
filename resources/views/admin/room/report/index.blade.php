@extends('admin.reports.pdf.layout')

@section('title', 'Relatório de quartos')
@section('report_title', 'Relatório de quartos')

@section('report_meta')
    @if (!empty($filters['room_type_id']) || !empty($filters['status']) || !empty($filters['start_date']) || !empty($filters['end_date']))
        <p class="meta">
            Filtros:
            Estado {{ $filters['status'] ?? 'todos' }};
            Registo de {{ !empty($filters['start_date']) ? \Illuminate\Support\Carbon::parse($filters['start_date'])->format('d/m/Y') : 'qualquer data' }}
            até {{ !empty($filters['end_date']) ? \Illuminate\Support\Carbon::parse($filters['end_date'])->format('d/m/Y') : 'qualquer data' }}.
        </p>
    @endif
@endsection

@section('content')
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Número</th>
                <th>Tipo de quarto</th>
                <th>Piso</th>
                <th>Capacidade</th>
                <th class="text-right">Tarifa / noite</th>
                <th>Estado</th>
                <th>Data de registo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rooms as $room)
                <tr>
                    <td>{{ $room->room_code }}</td>
                    <td>{{ $room->room_number }}</td>
                    <td>{{ $room->roomType?->name ?? '—' }}</td>
                    <td>{{ $room->floor }}</td>
                    <td>{{ $room->capacity }}</td>
                    <td class="text-right">{{ number_format((float) $room->effective_price, 2, ',', '.') }} Kz</td>
                    <td>{{ $room->status->label() }}</td>
                    <td>{{ $room->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Nenhum quarto encontrado com os filtros seleccionados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary"><strong>Total de quartos:</strong> {{ $rooms->count() }}</p>
@endsection
