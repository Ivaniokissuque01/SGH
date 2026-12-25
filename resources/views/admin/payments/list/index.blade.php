@extends('layouts.main')

@section('title', 'Pagamentos & Facturas — Hotel Miradouro')
@section('page_title', 'Pagamentos & Facturas')

@section('content')
    @php
        $ledger = [
            ['invoice' => 'FT 2026/0418', 'ref' => 'MRD-2051', 'guest' => 'Eng.º Mateus Kassoma', 'method' => 'Multicaixa Express', 'date' => '25/12/2026', 'status' => 'Pago', 'amount' => '840.000 Kz'],
            ['invoice' => 'FT 2026/0417', 'ref' => 'MRD-2040', 'guest' => 'Beatriz Lukamba', 'method' => 'TPA', 'date' => '24/12/2026', 'status' => 'Pago', 'amount' => '975.000 Kz'],
            ['invoice' => 'FT 2026/0416', 'ref' => 'MRD-2052', 'guest' => 'Dra. Esperança Tchindombe', 'method' => 'Transferência', 'date' => '25/12/2026', 'status' => 'Pendente', 'amount' => '435.000 Kz'],
            ['invoice' => 'FT 2026/0415', 'ref' => 'MRD-2053', 'guest' => 'João Paulo Ndalu', 'method' => 'Dinheiro', 'date' => '25/12/2026', 'status' => 'Pago', 'amount' => '190.000 Kz'],
            ['invoice' => 'FT 2026/0412', 'ref' => 'MRD-2029', 'guest' => 'Fernando José Kalunga', 'method' => 'Transferência', 'date' => '22/12/2026', 'status' => 'Anulado', 'amount' => '290.000 Kz'],
        ];
    @endphp

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;letter-spacing:-0.02em;">Pagamentos & Facturas</h2>
            <p class="mb-0" style="color:var(--lg-ink-secondary);">Livro financeiro de liquidações em Kwanzas (Kz) e facturação emitida.</p>
        </div>
        <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-secondary">Gerir Métodos de Pagamento</a>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3 class="card-title mb-0">Movimentos Financeiros Recentes</h3>
            <div class="lg-filter-bar" id="lg-pay-filters">
                <button type="button" class="lg-filter-pill is-active" data-pay-method="all">Todos</button>
                <button type="button" class="lg-filter-pill" data-pay-method="Multicaixa Express">Multicaixa Express</button>
                <button type="button" class="lg-filter-pill" data-pay-method="TPA">TPA</button>
                <button type="button" class="lg-filter-pill" data-pay-method="Transferência">Transferência</button>
                <button type="button" class="lg-filter-pill" data-pay-method="Dinheiro">Dinheiro</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Factura</th>
                        <th>Referência</th>
                        <th>Hóspede</th>
                        <th>Método</th>
                        <th>Data</th>
                        <th>Estado</th>
                        <th class="text-end">Montante</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ledger as $row)
                        @php
                            $pillClass = match ($row['status']) {
                                'Pago' => 'lg-pill-emerald',
                                'Pendente' => 'lg-pill-amber',
                                default => 'lg-pill-crimson',
                            };
                        @endphp
                        <tr data-method-row="{{ $row['method'] }}">
                            <td class="lg-mono fw-semibold">{{ $row['invoice'] }}</td>
                            <td class="lg-mono">{{ $row['ref'] }}</td>
                            <td class="fw-semibold">{{ $row['guest'] }}</td>
                            <td>{{ $row['method'] }}</td>
                            <td class="lg-mono">{{ $row['date'] }}</td>
                            <td><span class="lg-pill {{ $pillClass }}">{{ $row['status'] }}</span></td>
                            <td class="text-end lg-mono fw-semibold">{{ $row['amount'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('#lg-pay-filters [data-pay-method]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const method = btn.dataset.payMethod;
                document.querySelectorAll('#lg-pay-filters [data-pay-method]').forEach((b) => b.classList.toggle('is-active', b === btn));
                document.querySelectorAll('[data-method-row]').forEach((tr) => {
                    tr.classList.toggle('d-none', method !== 'all' && tr.dataset.methodRow !== method);
                });
            });
        });
    });
</script>
@endpush
