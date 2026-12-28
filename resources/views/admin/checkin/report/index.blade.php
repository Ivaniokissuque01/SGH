@extends('admin.reports.pdf.layout')

@section('title', 'Relatório de Check-in e Check-out')
@section('report_title', 'Relatório de Recepção — Check-in / Check-out')

@section('report_meta')
    <p class="meta">Referência operacional do dia: {{ ($generatedAt ?? now())->format('d/m/Y') }}</p>
@endsection

@section('content')
    <h3 style="margin: 12px 0 4px; font-size: 11px; color: #154D4A;">Chegadas Previstas ({{ $arrivals->count() }})</h3>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Hóspede</th>
                <th>Documento</th>
                <th>Quarto</th>
                <th>Hora</th>
                <th class="text-right">Total</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($arrivals as $row)
                <tr>
                    <td>{{ $row['code'] }}</td>
                    <td>{{ $row['guest'] }}</td>
                    <td>{{ $row['document'] }}</td>
                    <td>{{ $row['room'] }} · {{ $row['room_type'] }}</td>
                    <td>{{ $row['time'] }}</td>
                    <td class="text-right">{{ $row['amount'] }}</td>
                    <td>{{ $row['status'] }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Não há chegadas previstas para hoje.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3 style="margin: 16px 0 4px; font-size: 11px; color: #154D4A;">Partidas Previstas ({{ $departures->count() }})</h3>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Hóspede</th>
                <th>Documento</th>
                <th>Quarto</th>
                <th>Hora</th>
                <th class="text-right">Saldo</th>
                <th>Pagamento</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($departures as $row)
                <tr>
                    <td>{{ $row['code'] }}</td>
                    <td>{{ $row['guest'] }}</td>
                    <td>{{ $row['document'] }}</td>
                    <td>{{ $row['room'] }} · {{ $row['room_type'] }}</td>
                    <td>{{ $row['time'] }}</td>
                    <td class="text-right">{{ $row['balance'] }}</td>
                    <td>{{ $row['status'] }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Não há partidas previstas para hoje.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3 style="margin: 16px 0 4px; font-size: 11px; color: #154D4A;">Hóspedes em Estadia ({{ $inHouse->count() }})</h3>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Hóspede</th>
                <th>Documento</th>
                <th>Quarto</th>
                <th>Permanência</th>
                <th class="text-right">Saldo</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inHouse as $row)
                <tr>
                    <td>{{ $row['code'] }}</td>
                    <td>{{ $row['guest'] }}</td>
                    <td>{{ $row['document'] }}</td>
                    <td>{{ $row['room'] }} · {{ $row['room_type'] }}</td>
                    <td>{{ $row['time'] }}</td>
                    <td class="text-right">{{ $row['amount'] }}</td>
                    <td>{{ $row['status'] }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Não há hóspedes em estadia neste momento.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary">
        <strong>Chegadas:</strong> {{ $arrivals->count() }} ·
        <strong>Partidas:</strong> {{ $departures->count() }} ·
        <strong>Em estadia:</strong> {{ $inHouse->count() }}
    </p>
@endsection
