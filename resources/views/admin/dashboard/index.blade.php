@extends('layouts.main')

@section('title', 'Painel Principal — Hotel Miradouro')
@section('page_title', 'Painel Principal')

@section('content')
    @php
        $hour = (int) now()->format('H');
        $greeting = $hour < 12 ? 'Bom dia' : ($hour < 19 ? 'Boa tarde' : 'Boa noite');

        $arrivals = [
            ['code' => 'MRD-2051', 'guest' => 'Eng.º Mateus Kassoma', 'doc' => '004819204LA042', 'room' => '501', 'type' => 'Suite Presidencial', 'time' => '14:30', 'amount' => '840.000 Kz', 'status' => 'Confirmada'],
            ['code' => 'MRD-2052', 'guest' => 'Dra. Esperança Tchindombe', 'doc' => '005129384BA031', 'room' => '402', 'type' => 'Deluxe Vista Baía', 'time' => '15:00', 'amount' => '435.000 Kz', 'status' => 'Pendente'],
            ['code' => 'MRD-2053', 'guest' => 'João Paulo Ndalu', 'doc' => 'N1849203', 'room' => '214', 'type' => 'Standard', 'time' => '16:15', 'amount' => '190.000 Kz', 'status' => 'Confirmada'],
        ];

        $departures = [
            ['code' => 'MRD-2019', 'guest' => 'Carla Sofia Benguela', 'doc' => '003912847LA019', 'room' => '308', 'type' => 'Suite Executiva', 'time' => '11:00', 'amount' => '690.000 Kz', 'status' => 'Pago'],
            ['code' => 'MRD-2024', 'guest' => 'António Sebastião Kiala', 'doc' => '006745120LA045', 'room' => '206', 'type' => 'Deluxe Vista Baía', 'time' => '12:00', 'amount' => '290.000 Kz', 'status' => 'Pendente'],
        ];

        $inHouse = [
            ['code' => 'MRD-2040', 'guest' => 'Beatriz Lukamba', 'doc' => '007128945LA041', 'room' => '405', 'type' => 'Suite Executiva', 'time' => 'Até 28/12', 'amount' => '920.000 Kz', 'status' => 'Em Estadia'],
            ['code' => 'MRD-2044', 'guest' => 'Henrique Mavinga', 'doc' => '002918472LA022', 'room' => '302', 'type' => 'Deluxe Vista Baía', 'time' => 'Até 27/12', 'amount' => '580.000 Kz', 'status' => 'Em Estadia'],
            ['code' => 'MRD-2048', 'guest' => 'Isabel Chivukuvuku', 'doc' => 'N0928374', 'room' => '112', 'type' => 'Standard', 'time' => 'Até 26/12', 'amount' => '285.000 Kz', 'status' => 'Em Estadia'],
        ];

        $occupancyByCategory = [
            ['name' => 'Suite Presidencial', 'rate' => '420.000 Kz / noite', 'occupied' => 3, 'total' => 4, 'pct' => 75],
            ['name' => 'Suite Executiva', 'rate' => '230.000 Kz / noite', 'occupied' => 11, 'total' => 14, 'pct' => 79],
            ['name' => 'Deluxe Vista Baía', 'rate' => '145.000 Kz / noite', 'occupied' => 22, 'total' => 26, 'pct' => 85],
            ['name' => 'Standard', 'rate' => '95.000 Kz / noite', 'occupied' => 18, 'total' => 24, 'pct' => 75],
        ];
    @endphp

    {{-- Greeting & Primary Operational Action --}}
    <section class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
        <div>
            <p class="mb-1" style="font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--lg-gold);font-weight:600;">
                Hotel Miradouro · Marginal de Luanda
            </p>
            <h2 class="mb-1" style="font-size:1.55rem;font-weight:700;letter-spacing:-0.025em;">
                {{ $greeting }}, Direcção Operacional
            </h2>
            <p class="mb-0" style="color:var(--lg-ink-secondary);font-size:0.9rem;">
                Resumo do dia: <span class="lg-mono" style="font-weight:600;color:var(--lg-ink);">79%</span> de ocupação,
                <span class="lg-mono" style="font-weight:600;color:var(--lg-ink);">3</span> chegadas previstas e
                <span class="lg-mono" style="font-weight:600;color:var(--lg-ink);">2</span> partidas agendadas.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Mapa de Quartos</a>
            <button type="button" class="btn btn-primary" data-lg-open-reservation>
                + Nova Reserva
            </button>
        </div>
    </section>

    {{-- 4 Liquid Glass KPI Cards --}}
    <section class="lg-kpi-grid mb-4" aria-label="Indicadores principais">
        <article class="glass-card glass-card-interactive lg-kpi-card">
            <div class="lg-kpi-top">
                <span class="lg-kpi-label">Taxa de Ocupação</span>
                <span class="lg-kpi-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12a9 9 0 1 1-9-9"/><path d="M21 3v6h-6"/>
                    </svg>
                </span>
            </div>
            <h3 class="lg-kpi-value lg-mono">{{ $dashboardData['occupancyRate'] ?? '79,4%' }}</h3>
            <div class="lg-kpi-meta">
                <span>Face à semana anterior</span>
                <span class="lg-pill lg-pill-emerald lg-mono">{{ $dashboardData['newGuestsChange'] ?? '—' }}</span>
            </div>
        </article>

        <article class="glass-card glass-card-interactive lg-kpi-card">
            <div class="lg-kpi-top">
                <span class="lg-kpi-label">Quartos Disponíveis</span>
                <span class="lg-kpi-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8"/><path d="M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4"/>
                    </svg>
                </span>
            </div>
            <h3 class="lg-kpi-value lg-mono">{{ $dashboardData['totalRooms'] ?? '—' }}</h3>
            <div class="lg-kpi-meta">
                <span>Prontos para check-in</span>
                <span class="lg-mono" style="color:var(--lg-ink);font-weight:600;">{{ $dashboardData['availableRooms'] ?? '14' }} livres</span>
            </div>
        </article>

        <article class="glass-card glass-card-interactive lg-kpi-card">
            <div class="lg-kpi-top">
                <span class="lg-kpi-label">Check-ins / Check-outs do Dia</span>
                <span class="lg-kpi-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    </svg>
                </span>
            </div>
            <h3 class="lg-kpi-value lg-mono">{{ $dashboardData['newGuests'] ?? '—' }}</h3>
            <div class="lg-kpi-meta">
                <span>Entradas: <strong class="lg-mono">{{ $dashboardData['checkIns'] ?? '—' }}</strong></span>
                <span>Saídas: <strong class="lg-mono">{{ $dashboardData['checkOuts'] ?? '—' }}</strong></span>
            </div>
        </article>

        <article class="glass-card glass-card-interactive lg-kpi-card">
            <div class="lg-kpi-top">
                <span class="lg-kpi-label">Receita Mensal (Kz)</span>
                <span class="lg-kpi-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </span>
            </div>
            <h3 class="lg-kpi-value lg-mono">{{ $dashboardData['totalIncome'] ?? '—' }}</h3>
            <div class="lg-kpi-meta">
                <span>Receita acumulada</span>
                <span class="lg-pill lg-pill-gold lg-mono">14.850.000 Kz</span>
            </div>
        </article>
    </section>

    {{-- Analytics Row: Revenue Line/Area Chart + Occupancy by Room Type --}}
    <section class="lg-dashboard-charts mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h3 class="card-title mb-0">Evolução da Receita Mensal</h3>
                    <small style="color:var(--lg-ink-muted);">Facturação de estadias e serviços em Kwanzas (Kz)</small>
                </div>
                <span class="lg-pill lg-pill-gold lg-mono">Últimos 6 meses</span>
            </div>
            <div class="card-body">
                <div style="height:260px;position:relative;">
                    <canvas id="lg-revenue-chart" aria-label="Gráfico de receita mensal em Kwanzas"></canvas>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="card-title mb-0">Ocupação por Tipo de Quarto</h3>
                    <small style="color:var(--lg-ink-muted);">Distribuição actual por categoria</small>
                </div>
                <a href="{{ route('admin.room-types.index') }}" class="btn btn-secondary btn-sm">Gerir</a>
            </div>
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    @foreach ($occupancyByCategory as $category)
                        <div class="lg-occupancy-row">
                            <div class="d-flex justify-content-between align-items-baseline gap-2">
                                <div>
                                    <span style="font-weight:600;font-size:0.86rem;">{{ $category['name'] }}</span>
                                    <span class="lg-mono ms-2" style="font-size:0.74rem;color:var(--lg-ink-muted);">{{ $category['rate'] }}</span>
                                </div>
                                <span class="lg-mono" style="font-size:0.8rem;font-weight:600;">
                                    {{ $category['occupied'] }}/{{ $category['total'] }} ({{ $category['pct'] }}%)
                                </span>
                            </div>
                            <div class="lg-progress-track">
                                <div class="lg-progress-fill" style="width: {{ $category['pct'] }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="pt-3 mt-3 border-top d-flex justify-content-between align-items-center" style="font-size:0.8rem;color:var(--lg-ink-muted);">
                    <span>Total de quartos ocupados</span>
                    <strong class="lg-mono" style="color:var(--lg-ink);">54 / 68 quartos</strong>
                </div>
            </div>
        </div>
    </section>

    {{-- Tabbed "Movimentos do Dia" Glass Table --}}
    <section class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="card-title mb-0">Movimentos do Dia</h3>
                <small style="color:var(--lg-ink-muted);">Recepção e acompanhamento de hóspedes em tempo real</small>
            </div>
            <div class="lg-tabs" data-lg-tab-group="#lg-movements-container" role="tablist">
                <button type="button" class="lg-tab-btn is-active" data-lg-tab-target="chegadas" role="tab">Chegadas ({{ count($arrivals) }})</button>
                <button type="button" class="lg-tab-btn" data-lg-tab-target="partidas" role="tab">Partidas ({{ count($departures) }})</button>
                <button type="button" class="lg-tab-btn" data-lg-tab-target="estadia" role="tab">Em Estadia ({{ count($inHouse) }})</button>
            </div>
        </div>
        <div id="lg-movements-container" class="lg-skeleton-wrap">
            <div class="lg-skeleton-overlay" aria-hidden="true"></div>

            {{-- Chegadas --}}
            <div class="table-responsive" data-lg-tab-panel="chegadas">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Hóspede</th>
                            <th>Quarto</th>
                            <th>Hora Prevista</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th class="text-end">Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($arrivals as $item)
                            <tr>
                                <td class="lg-mono" style="font-weight:600;">{{ $item['code'] }}</td>
                                <td>
                                    <div style="font-weight:600;">{{ $item['guest'] }}</div>
                                    <div class="lg-mono" style="font-size:0.75rem;color:var(--lg-ink-muted);">{{ $item['doc'] }}</div>
                                </td>
                                <td>
                                    <span class="lg-mono" style="font-weight:600;">{{ $item['room'] }}</span>
                                    <span style="color:var(--lg-ink-muted);font-size:0.8rem;">· {{ $item['type'] }}</span>
                                </td>
                                <td class="lg-mono">{{ $item['time'] }}</td>
                                <td class="lg-mono" style="font-weight:600;">{{ $item['amount'] }}</td>
                                <td>
                                    <span class="lg-pill {{ $item['status'] === 'Confirmada' ? 'lg-pill-emerald' : 'lg-pill-amber' }}">{{ $item['status'] }}</span>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="window.lgShowToast('Check-in registado para {{ $item['guest'] }} (Quarto {{ $item['room'] }}).')">
                                        Efectuar Check-in
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Partidas --}}
            <div class="table-responsive d-none" data-lg-tab-panel="partidas">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Hóspede</th>
                            <th>Quarto</th>
                            <th>Check-out</th>
                            <th>Conta Total</th>
                            <th>Pagamento</th>
                            <th class="text-end">Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($departures as $item)
                            <tr>
                                <td class="lg-mono" style="font-weight:600;">{{ $item['code'] }}</td>
                                <td>
                                    <div style="font-weight:600;">{{ $item['guest'] }}</div>
                                    <div class="lg-mono" style="font-size:0.75rem;color:var(--lg-ink-muted);">{{ $item['doc'] }}</div>
                                </td>
                                <td>
                                    <span class="lg-mono" style="font-weight:600;">{{ $item['room'] }}</span>
                                    <span style="color:var(--lg-ink-muted);font-size:0.8rem;">· {{ $item['type'] }}</span>
                                </td>
                                <td class="lg-mono">{{ $item['time'] }}</td>
                                <td class="lg-mono" style="font-weight:600;">{{ $item['amount'] }}</td>
                                <td>
                                    <span class="lg-pill {{ $item['status'] === 'Pago' ? 'lg-pill-emerald' : 'lg-pill-amber' }}">{{ $item['status'] }}</span>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.lgShowToast('Check-out concluído para {{ $item['guest'] }} (Quarto {{ $item['room'] }}).')">
                                        Concluir Check-out
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Em Estadia --}}
            <div class="table-responsive d-none" data-lg-tab-panel="estadia">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Hóspede</th>
                            <th>Quarto</th>
                            <th>Permanência</th>
                            <th>Saldo</th>
                            <th>Estado</th>
                            <th class="text-end">Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inHouse as $item)
                            <tr>
                                <td class="lg-mono" style="font-weight:600;">{{ $item['code'] }}</td>
                                <td>
                                    <div style="font-weight:600;">{{ $item['guest'] }}</div>
                                    <div class="lg-mono" style="font-size:0.75rem;color:var(--lg-ink-muted);">{{ $item['doc'] }}</div>
                                </td>
                                <td>
                                    <span class="lg-mono" style="font-weight:600;">{{ $item['room'] }}</span>
                                    <span style="color:var(--lg-ink-muted);font-size:0.8rem;">· {{ $item['type'] }}</span>
                                </td>
                                <td class="lg-mono">{{ $item['time'] }}</td>
                                <td class="lg-mono" style="font-weight:600;">{{ $item['amount'] }}</td>
                                <td><span class="lg-pill lg-pill-emerald">{{ $item['status'] }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('admin.services.index') }}" class="btn btn-secondary btn-sm">Lançar Consumo</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Quartos Populares --}}
    <section>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="mb-0" style="font-size:1.05rem;font-weight:650;">Quartos populares</h3>
                <small style="color:var(--lg-ink-muted);">Categorias em destaque no Hotel Miradouro</small>
            </div>
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary btn-sm">Ver mapa completo</a>
        </div>
        <div class="lg-room-grid">
            <article class="glass-card glass-card-interactive lg-room-tile">
                <div class="popular-rooms">
                    <img src="{{ asset('assest/images/roomgrid-img/pic-1.jpg') }}" alt="Suite Presidencial 501">
                    <div class="content">
                        <span class="lg-pill lg-pill-emerald" style="background:rgba(255,255,255,0.88)!important;">Disponível</span>
                        <h3 class="pt-2 pb-1 m-0"><a href="{{ route('admin.rooms.index') }}">Suite Presidencial · 501</a></h3>
                        <span class="lg-mono text-white" style="font-size:0.8rem;">420.000 Kz / noite</span>
                    </div>
                </div>
            </article>
            <article class="glass-card glass-card-interactive lg-room-tile">
                <div class="popular-rooms">
                    <img src="{{ asset('assest/images/roomgrid-img/pic-2.jpg') }}" alt="Deluxe Vista Baía 402">
                    <div class="content">
                        <span class="lg-pill lg-pill-gold" style="background:rgba(255,255,255,0.88)!important;">Ocupado</span>
                        <h3 class="pt-2 pb-1 m-0"><a href="{{ route('admin.rooms.index') }}">Deluxe Vista Baía · 402</a></h3>
                        <span class="lg-mono text-white" style="font-size:0.8rem;">145.000 Kz / noite</span>
                    </div>
                </div>
            </article>
            <article class="glass-card glass-card-interactive lg-room-tile">
                <div class="popular-rooms">
                    <img src="{{ asset('assest/images/roomgrid-img/pic-3.jpg') }}" alt="Suite Executiva 308">
                    <div class="content">
                        <span class="lg-pill lg-pill-emerald" style="background:rgba(255,255,255,0.88)!important;">Disponível</span>
                        <h3 class="pt-2 pb-1 m-0"><a href="{{ route('admin.rooms.index') }}">Suite Executiva · 308</a></h3>
                        <span class="lg-mono text-white" style="font-size:0.8rem;">230.000 Kz / noite</span>
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    window.dashboardData = @json($dashboardData ?? []);

    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('lg-revenue-chart');
        if (!canvas || typeof Chart === 'undefined') {
            return;
        }

        const ctx = canvas.getContext('2d');
        const goldGradient = ctx.createLinearGradient(0, 0, 0, 260);
        goldGradient.addColorStop(0, 'rgba(154, 123, 60, 0.28)');
        goldGradient.addColorStop(1, 'rgba(154, 123, 60, 0.01)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                datasets: [
                    {
                        label: 'Receita (Milhões Kz)',
                        data: [10.4, 11.8, 11.2, 13.1, 13.9, 14.85],
                        borderColor: '#9A7B3C',
                        backgroundColor: goldGradient,
                        borderWidth: 2.5,
                        pointBackgroundColor: '#111111',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        lineTension: 0.35,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: { display: false },
                tooltips: {
                    backgroundColor: 'rgba(17, 17, 17, 0.90)',
                    titleFontFamily: 'Inter',
                    bodyFontFamily: 'IBM Plex Mono',
                    callbacks: {
                        label: (item) => ' ' + Number(item.yLabel).toFixed(2).replace('.', ',') + ' M Kz'
                    }
                },
                scales: {
                    xAxes: [{
                        gridLines: { display: false },
                        ticks: { fontColor: '#6B7280', fontFamily: 'Inter' }
                    }],
                    yAxes: [{
                        gridLines: { color: 'rgba(17, 17, 17, 0.06)', drawBorder: false },
                        ticks: {
                            fontColor: '#6B7280',
                            fontFamily: 'IBM Plex Mono',
                            callback: (val) => val + ' M Kz'
                        }
                    }]
                }
            }
        });
    });
</script>
@endpush
