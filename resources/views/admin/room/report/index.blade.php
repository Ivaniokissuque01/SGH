<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de quartos</title>
    <style>
        @page {
            margin: 28px;
        }

        body {
            color: #2D3134;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        h1 {
            margin-bottom: 4px;
            font-size: 18px;
        }

        p {
            margin: 0 0 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #D9DDE1;
            padding: 7px;
            text-align: left;
        }

        th {
            background: #F3F4F6;
        }
    </style>
</head>
<body>
    <h1>SGH — Sistema de Gestão Hoteleira</h1>
    <p>Relatório de quartos</p>
    <p>Data de geração: {{ $generatedAt->format('d/m/Y H:i') }}</p>
    @if (!empty($filters['room_type']) || !empty($filters['status']) || !empty($filters['start_date']) || !empty($filters['end_date']))
        <p>
            Filtros:
            Tipo {{ $filters['room_type'] ?? 'todos' }};
            Estado {{ $filters['status'] ?? 'todos' }};
            Registo de {{ !empty($filters['start_date']) ? \Illuminate\Support\Carbon::parse($filters['start_date'])->format('d/m/Y') : 'qualquer data' }}
            até {{ !empty($filters['end_date']) ? \Illuminate\Support\Carbon::parse($filters['end_date'])->format('d/m/Y') : 'qualquer data' }}.
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Número</th>
                <th>Tipo de quarto</th>
                <th>Piso</th>
                <th>Capacidade</th>
                <th>Preço por noite</th>
                <th>Estado</th>
                <th>Data de registo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rooms as $room)
                @php
                    $roomCapacity = $room->roomType?->capacity ?? $room->capacity;
                    $roomPrice = $room->roomType?->price_per_night ?? $room->price_per_night;
                @endphp
                <tr>
                    <td>{{ $room->room_code }}</td>
                    <td>{{ $room->room_number }}</td>
                    <td>{{ $room->roomType?->name ?? $room->room_type ?? '—' }}</td>
                    <td>{{ $room->floor }}</td>
                    <td>{{ $roomCapacity ?? '—' }}</td>
                    <td>{{ $roomPrice !== null ? number_format((float) $roomPrice, 2, ',', '.').' Kz' : '—' }}</td>
                    <td>{{ $room->status }}</td>
                    <td>{{ $room->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Nenhum quarto encontrado com os filtros seleccionados.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
