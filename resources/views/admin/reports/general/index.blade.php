@extends('admin.reports.pdf.layout')

@section('title', 'Balanço Geral — SGH')
@section('report_title', 'Balanço Geral — Resumo Consolidado de Todos os Relatórios')

@section('report_meta')
    @if (! empty($filters['start_date']) || ! empty($filters['end_date']))
        <p class="meta">
            Período analisado:
            {{ ! empty($filters['start_date']) ? \Illuminate\Support\Carbon::parse($filters['start_date'])->format('d/m/Y') : 'início' }}
            até
            {{ ! empty($filters['end_date']) ? \Illuminate\Support\Carbon::parse($filters['end_date'])->format('d/m/Y') : 'actualidade' }}.
        </p>
    @else
        <p class="meta">Período analisado: Acumulado geral da unidade.</p>
    @endif
@endsection

@section('content')
    <table>
        <thead>
            <tr>
                <th>Volume Previsto (Reservas + Consumos)</th>
                <th>Total Recebido (Pagamentos)</th>
                <th>Saldo Pendente</th>
                <th>Taxa de Cobrança</th>
                <th>Taxa de Ocupação Actual</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-right"><strong>{{ number_format((float) $balance['totalExpectedRevenue'], 2, ',', '.') }} Kz</strong></td>
                <td class="text-right"><strong>{{ number_format((float) $balance['totalReceived'], 2, ',', '.') }} Kz</strong></td>
                <td class="text-right"><strong>{{ number_format((float) $balance['pendingBalance'], 2, ',', '.') }} Kz</strong></td>
                <td class="text-right"><strong>{{ number_format((float) $balance['collectionRate'], 1, ',', '.') }}%</strong></td>
                <td class="text-right"><strong>{{ number_format((float) $balance['occupancyRate'], 1, ',', '.') }}%</strong> ({{ $balance['occupiedRooms'] }}/{{ $balance['activeRooms'] }})</td>
            </tr>
        </tbody>
    </table>

    <h3 style="margin: 14px 0 4px; font-size: 11px; color: #154D4A;">Resumo Consolidado por Módulo</h3>
    <table>
        <thead>
            <tr>
                <th>Módulo</th>
                <th class="text-right">Total de Registos</th>
                <th>Indicadores Principais</th>
                <th class="text-right">Montante Associado (Kz)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($moduleSummaries as $row)
                <tr>
                    <td><strong>{{ $row['module'] }}</strong></td>
                    <td class="text-right">{{ $row['count'] }}</td>
                    <td>{{ $row['summary'] }}</td>
                    <td class="text-right">
                        @if ($row['amount'] !== null)
                            {{ number_format((float) $row['amount'], 2, ',', '.') }} Kz
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="margin: 14px 0 4px; font-size: 11px; color: #154D4A;">Receita Recebida por Método de Pagamento</h3>
    <table>
        <thead>
            <tr>
                <th>Método de Pagamento</th>
                <th class="text-right">Pagamentos Liquidados</th>
                <th class="text-right">Participação (%)</th>
                <th class="text-right">Total Recebido (Kz)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($paymentsByMethod as $methodRow)
                <tr>
                    <td>{{ $methodRow['label'] }}</td>
                    <td class="text-right">{{ $methodRow['count'] }}</td>
                    <td class="text-right">{{ number_format((float) $methodRow['share'], 1, ',', '.') }}%</td>
                    <td class="text-right">{{ number_format((float) $methodRow['total'], 2, ',', '.') }} Kz</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="summary">
        <strong>Reservas:</strong> {{ number_format((float) $balance['reservationsAmount'], 2, ',', '.') }} Kz ·
        <strong>Consumos:</strong> {{ number_format((float) $balance['consumptionsAmount'], 2, ',', '.') }} Kz ·
        <strong>Total Recebido:</strong> {{ number_format((float) $balance['totalReceived'], 2, ',', '.') }} Kz
    </p>
@endsection
