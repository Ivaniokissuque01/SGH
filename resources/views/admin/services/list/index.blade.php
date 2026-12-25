@extends('layouts.main')

@section('title', 'Serviços & Consumos — Hotel Miradouro')
@section('page_title', 'Serviços & Consumos')

@section('content')
    @php
        $catalogue = [
            ['name' => 'Restaurante Miradouro (Jantar Executivo)', 'category' => 'Restauração', 'price' => '38.000 Kz', 'status' => 'Activo'],
            ['name' => 'Transfer Aeroporto 4 de Fevereiro', 'category' => 'Transporte', 'price' => '35.000 Kz', 'status' => 'Activo'],
            ['name' => 'Spa & Massagem Relaxante', 'category' => 'Bem-estar', 'price' => '55.000 Kz', 'status' => 'Activo'],
            ['name' => 'Lavandaria & Engomadoria Express', 'category' => 'Governança', 'price' => '18.500 Kz', 'status' => 'Activo'],
        ];
        $consumptions = [
            ['ref' => 'MRD-2040', 'guest' => 'Beatriz Lukamba', 'room' => '405', 'service' => 'Spa & Massagem Relaxante', 'qty' => 1, 'date' => '25/12/2026 11:20', 'total' => '55.000 Kz'],
            ['ref' => 'MRD-2044', 'guest' => 'Henrique Mavinga', 'room' => '302', 'service' => 'Restaurante Miradouro (Jantar Executivo)', 'qty' => 2, 'date' => '24/12/2026 20:45', 'total' => '76.000 Kz'],
            ['ref' => 'MRD-2048', 'guest' => 'Isabel Chivukuvuku', 'room' => '112', 'service' => 'Transfer Aeroporto 4 de Fevereiro', 'qty' => 1, 'date' => '24/12/2026 14:10', 'total' => '35.000 Kz'],
        ];
    @endphp

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;letter-spacing:-0.02em;">Serviços & Consumos</h2>
            <p class="mb-0" style="color:var(--lg-ink-secondary);">Catálogo de serviços adicionais e consumos lançados nas contas dos hóspedes.</p>
        </div>
    </div>

    <div class="lg-kpi-grid mb-4">
        @foreach ($catalogue as $srv)
            <article class="glass-card glass-card-interactive p-3 d-flex flex-column justify-content-between gap-2">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <span class="lg-pill lg-pill-slate">{{ $srv['category'] }}</span>
                    <span class="lg-pill lg-pill-emerald">{{ $srv['status'] }}</span>
                </div>
                <h3 class="mb-0" style="font-size:0.92rem;font-weight:650;">{{ $srv['name'] }}</h3>
                <div class="lg-mono fw-bold" style="font-size:1.05rem;color:var(--lg-gold);">{{ $srv['price'] }}</div>
            </article>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Consumos Registados por Reserva</h3>
            <span class="lg-mono" style="font-size:0.82rem;color:var(--lg-ink-muted);">Total: 166.000 Kz</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Reserva</th>
                        <th>Hóspede</th>
                        <th>Quarto</th>
                        <th>Serviço</th>
                        <th>Qtd.</th>
                        <th>Data / Hora</th>
                        <th class="text-end">Valor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($consumptions as $c)
                        <tr>
                            <td class="lg-mono fw-semibold">{{ $c['ref'] }}</td>
                            <td class="fw-semibold">{{ $c['guest'] }}</td>
                            <td class="lg-mono">{{ $c['room'] }}</td>
                            <td>{{ $c['service'] }}</td>
                            <td class="lg-mono">{{ $c['qty'] }}</td>
                            <td class="lg-mono">{{ $c['date'] }}</td>
                            <td class="text-end lg-mono fw-semibold">{{ $c['total'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
