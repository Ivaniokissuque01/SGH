@extends('admin.reports.pdf.layout')

@section('title', 'Relatório de Reservas')
@section('report_title', 'Relatório de Reservas')

@section('report_meta')
    @if (! empty($filters['search']) || ! empty($filters['status']) || ! empty($filters['start_date']) || ! empty($filters['end_date']))
        <p class="meta">
            Filtros:
            Estado {{ ! empty($filters['status']) ? (\App\Enums\ReservationStatus::tryFrom($filters['status'])?->label() ?? $filters['status']) : 'todos' }};
            Check-in de {{ ! empty($filters['start_date']) ? \Illuminate\Support\Carbon::parse($filters['start_date'])->format('d/m/Y') : 'início' }}
            até {{ ! empty($filters['end_date']) ? \Illuminate\Support\Carbon::parse($filters['end_date'])->format('d/m/Y') : 'actualidade' }}.
        </p>
    @endif
@endsection

@section('content')
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Hóspede</th>
                <th>Quarto</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th class="text-right">Noites</th>
                <th>Estado</th>
                <th class="text-right">Total (Kz)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservations as $reservation)
                @php($reservationRoom = $reservation->reservationRooms->first())
                <tr>
                    <td>{{ $reservation->code ?? $reservation->reservation_code }}</td>
                    <td>{{ $reservation->guest?->company_name ?: ($reservation->guest?->name ?? '—') }}</td>
                    <td>
                        @if ($reservationRoom?->room)
                            Quarto {{ $reservationRoom->room->room_number }} — {{ $reservationRoom->room->roomType?->name ?? '—' }}
                        @else
                            —
                        @endif
                    </td>
                    <td>{{ $reservation->check_in_date?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $reservation->check_out_date?->format('d/m/Y') ?? '—' }}</td>
                    <td class="text-right">{{ $reservation->check_in_date && $reservation->check_out_date ? $reservation->check_in_date->diffInDays($reservation->check_out_date) : 0 }}</td>
                    <td>{{ $reservation->status->label() }}</td>
                    <td class="text-right">{{ number_format((float) $reservation->total_amount, 2, ',', '.') }} Kz</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Nenhuma reserva encontrada com os filtros seleccionados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary">
        <strong>Total de reservas:</strong> {{ $reservations->count() }} ·
        <strong>Valor total reservado:</strong> {{ number_format((float) $totalAmount, 2, ',', '.') }} Kz
    </p>
@endsection
