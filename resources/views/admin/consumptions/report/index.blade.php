@extends('admin.reports.pdf.layout')

@section('title', 'Relatório de consumos')
@section('report_title', 'Relatório de consumos por reserva')

@section('content')
    <table>
        <thead>
            <tr>
                <th>Reserva</th>
                <th>Hóspede</th>
                <th>Quarto</th>
                <th>Serviço</th>
                <th>Qtd.</th>
                <th class="text-right">Preço unit.</th>
                <th>Data / Hora</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($consumptions as $consumption)
                <tr>
                    <td>{{ $consumption->reservation?->reservation_code ?? '—' }}</td>
                    <td>{{ $consumption->reservation?->guest?->name ?? '—' }}</td>
                    <td>{{ $consumption->reservationRoom?->room?->room_number ?? 'Geral' }}</td>
                    <td>{{ $consumption->service?->name ?? '—' }}</td>
                    <td>{{ $consumption->quantity }}</td>
                    <td class="text-right">{{ number_format((float) $consumption->unit_price, 2, ',', '.') }} Kz</td>
                    <td>{{ $consumption->consumed_at->format('d/m/Y H:i') }}</td>
                    <td class="text-right">{{ number_format((float) $consumption->total_price, 2, ',', '.') }} Kz</td>
                </tr>
            @empty
                <tr><td colspan="8">Nenhum consumo encontrado com os filtros seleccionados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary">
        <strong>Quantidade total:</strong> {{ $totalQuantity }} ·
        <strong>Valor total:</strong> {{ number_format($totalAmount, 2, ',', '.') }} Kz
    </p>
@endsection
