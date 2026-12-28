@extends('layouts.main')

@section('title', 'Painel Principal')
@section('page_title', 'Painel Principal')

@section('content')
    @php
        $hour = (int) now()->format('H');
        $greeting = $hour < 12 ? 'Bom dia' : ($hour < 19 ? 'Boa tarde' : 'Boa noite');
    @endphp

    {{-- Greeting & Primary Operational Action --}}
    <section class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
        <div>
            <p class="mb-1" style="font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--lg-gold);font-weight:600;">
                Resumo operacional de hoje
            </p>
            <h2 class="mb-1" style="font-size:1.55rem;font-weight:700;letter-spacing:-0.025em;">
                {{ $greeting }}, {{ auth()->user()->display_name }}
            </h2>
            <p class="mb-0" style="color:var(--lg-ink-secondary);font-size:0.9rem;">
                Resumo do dia: <span class="lg-mono" style="font-weight:600;color:var(--lg-ink);">{{ $dashboardData['occupancyRate'] }}</span> de ocupação,
                <span class="lg-mono" style="font-weight:600;color:var(--lg-ink);">{{ $arrivals->count() }}</span> chegadas previstas e
                <span class="lg-mono" style="font-weight:600;color:var(--lg-ink);">{{ $departures->count() }}</span> partidas agendadas.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if (auth()->user()->hasPermission('rooms.manage'))
                <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Mapa de Quartos</a>
            @endif
            @if (auth()->user()->hasPermission('reservations.manage'))
                <a href="{{ route('admin.reservations.index') }}#new-reservation" class="btn btn-primary">+ Nova Reserva</a>
            @endif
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
            <h3 class="lg-kpi-value lg-mono">{{ $dashboardData['occupancyRate'] }}</h3>
            <div class="lg-kpi-meta">
                <span>Quartos ocupados</span>
                <span class="lg-pill lg-pill-emerald lg-mono">{{ $occupiedRooms }}/{{ $totalRooms }}</span>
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
            <h3 class="lg-kpi-value lg-mono">{{ $dashboardData['availableRooms'] }}</h3>
            <div class="lg-kpi-meta">
                <span>Prontos para check-in</span>
                <span class="lg-mono" style="color:var(--lg-ink);font-weight:600;">{{ $dashboardData['totalRooms'] }} quartos activos</span>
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
            <h3 class="lg-kpi-value lg-mono">{{ $dashboardData['todayMovements'] }}</h3>
            <div class="lg-kpi-meta">
                <span>Entradas: <strong class="lg-mono">{{ $dashboardData['checkIns'] }}</strong></span>
                <span>Saídas: <strong class="lg-mono">{{ $dashboardData['checkOuts'] }}</strong></span>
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
            <h3 class="lg-kpi-value lg-mono">{{ $dashboardData['totalIncome'] }}</h3>
            <div class="lg-kpi-meta">
                <span>Receita recebida no mês</span>
                <span class="lg-pill lg-pill-gold lg-mono">{{ now()->format('m/Y') }}</span>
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
                @if (auth()->user()->hasPermission('room-types.manage'))
                    <a href="{{ route('admin.room-types.index') }}" class="btn btn-secondary btn-sm">Gerir</a>
                @endif
            </div>
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    @forelse ($occupancyByCategory as $category)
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
                    @empty
                        <p class="mb-0 text-muted">Ainda não existem tipos de quarto activos.</p>
                    @endforelse
                </div>
                <div class="pt-3 mt-3 border-top d-flex justify-content-between align-items-center" style="font-size:0.8rem;color:var(--lg-ink-muted);">
                    <span>Total de quartos ocupados</span>
                    <strong class="lg-mono" style="color:var(--lg-ink);">{{ $occupiedRooms }} / {{ $totalRooms }} quartos</strong>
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
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($arrivals as $item)
                            <tr>
                                <td class="lg-mono" style="font-weight:600;">{{ $item['code'] }}</td>
                                <td>
                                    <div style="font-weight:600;">{{ $item['guest'] }}</div>
                                    <div class="lg-mono" style="font-size:0.75rem;color:var(--lg-ink-muted);">{{ $item['document'] }}</div>
                                </td>
                                <td>
                                    <span class="lg-mono" style="font-weight:600;">{{ $item['room'] }}</span>
                                    <span style="color:var(--lg-ink-muted);font-size:0.8rem;">· {{ $item['room_type'] }}</span>
                                </td>
                                <td class="lg-mono">{{ $item['time'] }}</td>
                                <td class="lg-mono" style="font-weight:600;">{{ $item['amount'] }}</td>
                                <td>
                                    <span class="lg-pill {{ $item['status_value'] === \App\Enums\ReservationStatus::Confirmed->value ? 'lg-pill-emerald' : 'lg-pill-amber' }}">{{ $item['status'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Não há chegadas previstas para hoje.</td></tr>
                        @endforelse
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
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($departures as $item)
                            <tr>
                                <td class="lg-mono" style="font-weight:600;">{{ $item['code'] }}</td>
                                <td>
                                    <div style="font-weight:600;">{{ $item['guest'] }}</div>
                                    <div class="lg-mono" style="font-size:0.75rem;color:var(--lg-ink-muted);">{{ $item['document'] }}</div>
                                </td>
                                <td>
                                    <span class="lg-mono" style="font-weight:600;">{{ $item['room'] }}</span>
                                    <span style="color:var(--lg-ink-muted);font-size:0.8rem;">· {{ $item['room_type'] }}</span>
                                </td>
                                <td class="lg-mono">{{ $item['time'] }}</td>
                                <td class="lg-mono" style="font-weight:600;">{{ $item['amount'] }}</td>
                                <td>
                                    <span class="lg-pill {{ $item['status'] === 'Liquidado' ? 'lg-pill-emerald' : 'lg-pill-amber' }}">{{ $item['status'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Não há partidas previstas para hoje.</td></tr>
                        @endforelse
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
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inHouse as $item)
                            <tr>
                                <td class="lg-mono" style="font-weight:600;">{{ $item['code'] }}</td>
                                <td>
                                    <div style="font-weight:600;">{{ $item['guest'] }}</div>
                                    <div class="lg-mono" style="font-size:0.75rem;color:var(--lg-ink-muted);">{{ $item['document'] }}</div>
                                </td>
                                <td>
                                    <span class="lg-mono" style="font-weight:600;">{{ $item['room'] }}</span>
                                    <span style="color:var(--lg-ink-muted);font-size:0.8rem;">· {{ $item['room_type'] }}</span>
                                </td>
                                <td class="lg-mono">{{ $item['time'] }}</td>
                                <td class="lg-mono" style="font-weight:600;">{{ $item['amount'] }}</td>
                                <td><span class="lg-pill lg-pill-emerald">{{ $item['status'] }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Não há hóspedes em estadia neste momento.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Quartos Populares --}}
    @if (auth()->user()->hasPermission('rooms.manage'))
    <section>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="mb-0" style="font-size:1.05rem;font-weight:650;">Quartos com mais reservas</h3>
                <small style="color:var(--lg-ink-muted);">Quartos ordenados pela quantidade de reservas registadas</small>
            </div>
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary btn-sm">Ver mapa completo</a>
        </div>
        @if ($popularRooms->isNotEmpty())
            <div class="lg-room-grid">
                @foreach ($popularRooms as $room)
                    <article class="glass-card glass-card-interactive lg-room-tile">
                        <div class="popular-rooms">
                            <img
                                src="{{ $room->image ? \Illuminate\Support\Facades\Storage::disk('public')->url($room->image) : asset('assest/images/roomgrid-img/pic-1.jpg') }}"
                                alt="Quarto {{ $room->room_number }}"
                            >
                            <div class="content">
                                <span class="lg-pill {{ $room->status === \App\Enums\RoomStatus::Available ? 'lg-pill-emerald' : 'lg-pill-gold' }}" style="background:rgba(255,255,255,0.92)!important;backdrop-filter:blur(8px);">
                                    {{ $room->status->label() }}
                                </span>
                                <h3 class="pt-2 pb-1 m-0">
                                    <a href="{{ route('admin.rooms.show', $room) }}">Quarto {{ $room->room_number }} · {{ $room->roomType?->name ?? 'Sem categoria' }}</a>
                                </h3>
                                <span class="lg-mono text-white" style="font-size:0.8rem;">
                                    {{ number_format((float) $room->effective_price, 2, ',', '.') }} Kz / noite
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <p class="text-muted">Ainda não existem quartos para apresentar.</p>
        @endif
    </section>
    @endif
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
        const tealGradient = ctx.createLinearGradient(0, 0, 0, 260);
        tealGradient.addColorStop(0, 'rgba(21, 77, 74, 0.24)');
        tealGradient.addColorStop(0.7, 'rgba(22, 163, 100, 0.06)');
        tealGradient.addColorStop(1, 'rgba(21, 77, 74, 0.00)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($revenueChart['labels']),
                datasets: [
                    {
                        label: 'Receita (Milhões Kz)',
                        data: @json($revenueChart['values']),
                        borderColor: '#154D4A',
                        backgroundColor: tealGradient,
                        borderWidth: 2.8,
                        pointBackgroundColor: '#154D4A',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2.5,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        lineTension: 0.38,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: { display: false },
                tooltips: {
                    backgroundColor: '#154D4A',
                    borderColor: 'rgba(255, 255, 255, 0.16)',
                    borderWidth: 1,
                    titleFontColor: '#FFFFFF',
                    bodyFontColor: '#D6F5E6',
                    titleFontFamily: 'Inter',
                    bodyFontFamily: 'IBM Plex Mono',
                    callbacks: {
                        label: (item) => ' ' + Number(item.yLabel).toFixed(2).replace('.', ',') + ' M Kz'
                    }
                },
                scales: {
                    xAxes: [{
                        gridLines: { display: false },
                        ticks: { fontColor: '#708785', fontFamily: 'Inter' }
                    }],
                    yAxes: [{
                        gridLines: { color: 'rgba(21, 77, 74, 0.08)', drawBorder: false },
                        ticks: {
                            fontColor: '#708785',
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
