@extends('admin.reports.pdf.layout')

@section('title', 'Relatório de Pagamentos')
@section('report_title', 'Relatório de Pagamentos & Facturas')

@section('report_meta')
    @if (! empty($filters['payment_method']) || ! empty($filters['status']) || ! empty($filters['start_date']) || ! empty($filters['end_date']))
        <p class="meta">
            Filtros:
            Método {{ ! empty($filters['payment_method']) ? (\App\Enums\PaymentMethod::tryFrom($filters['payment_method'])?->label() ?? $filters['payment_method']) : 'todos' }};
            Período de {{ ! empty($filters['start_date']) ? \Illuminate\Support\Carbon::parse($filters['start_date'])->format('d/m/Y') : 'início' }}
            até {{ ! empty($filters['end_date']) ? \Illuminate\Support\Carbon::parse($filters['end_date'])->format('d/m/Y') : 'actualidade' }}.
        </p>
    @endif
@endsection

@section('content')
    <table>
        <thead>
            <tr>
                <th>Recibo</th>
                <th>Factura</th>
                <th>Hóspede</th>
                <th>Método de Pagamento</th>
                <th>Referência</th>
                <th>Data</th>
                <th>Estado</th>
                <th class="text-right">Montante (Kz)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                <tr>
                    <td>{{ $payment->receipt_code ?? '—' }}</td>
                    <td>{{ $payment->invoice?->invoice_number ?? '—' }}</td>
                    <td>{{ $payment->reservation?->guest?->company_name ?: ($payment->reservation?->guest?->name ?? '—') }}</td>
                    <td>{{ $payment->payment_method?->label() ?? '—' }}</td>
                    <td>{{ $payment->reference ?: '—' }}</td>
                    <td>{{ $payment->paid_at?->format('d/m/Y H:i') ?? '—' }}</td>
                    <td>{{ $payment->status->label() }}</td>
                    <td class="text-right">{{ number_format((float) $payment->amount, 2, ',', '.') }} Kz</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Nenhum pagamento encontrado com os filtros seleccionados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table style="margin-top: 14px;">
        <thead>
            <tr>
                <th>Resumo por Método de Pagamento</th>
                <th class="text-right">Movimentos Pagos</th>
                <th class="text-right">Total Recebido (Kz)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($totalsByMethod as $row)
                <tr>
                    <td>{{ $row['label'] }}</td>
                    <td class="text-right">{{ $row['count'] }}</td>
                    <td class="text-right">{{ number_format((float) $row['total'], 2, ',', '.') }} Kz</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="summary">
        <strong>Total de movimentos:</strong> {{ $payments->count() }} ·
        <strong>Total recebido (Pagos):</strong> {{ number_format((float) $totalPaid, 2, ',', '.') }} Kz
    </p>
@endsection
