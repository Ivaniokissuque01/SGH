@extends('layouts.main')

@section('title', 'Relatórios — Balanço Geral')
@section('page_title', 'Relatórios & Balanço Geral')

@section('content')
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
        <div>
            <p class="mb-1" style="font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--lg-gold);font-weight:600;">
                Consolidação Operacional e Financeira
            </p>
            <h2 class="mb-1" style="font-size:1.4rem;font-weight:700;letter-spacing:-0.02em;">Centro de Relatórios — Balanço Geral</h2>
            <p class="mb-0" style="color:var(--lg-ink-secondary);">
                Resumo consolidado de todos os módulos da unidade e acesso directo aos relatórios PDF individuais.
            </p>
        </div>
        <a href="{{ route('admin.reports.general', $periodParams) }}" class="btn btn-primary">
            Descarregar Balanço Geral (PDF)
        </a>
    </div>

    {{-- Period Filter --}}
    <form action="{{ route('admin.reports.index') }}" method="GET" class="glass-card p-3 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="report-start-date" class="form-label">Período — Data inicial</label>
                <input
                    id="report-start-date"
                    type="date"
                    name="start_date"
                    value="{{ $filters['start_date'] ?? '' }}"
                    class="form-control @error('start_date') is-invalid @enderror"
                >
                @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="report-end-date" class="form-label">Período — Data final</label>
                <input
                    id="report-end-date"
                    type="date"
                    name="end_date"
                    value="{{ $filters['end_date'] ?? '' }}"
                    class="form-control @error('end_date') is-invalid @enderror"
                >
                @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary">Actualizar balanço</button>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Limpar período</a>
            </div>
        </div>
    </form>

    {{-- Executive KPIs of the General Balance --}}
    <section class="lg-kpi-grid mb-4" aria-label="Indicadores do Balanço Geral">
        <article class="glass-card lg-kpi-card">
            <div class="lg-kpi-top">
                <span class="lg-kpi-label">Receita Recebida</span>
                <span class="lg-pill lg-pill-emerald lg-mono">{{ number_format($balance['collectionRate'], 1, ',', '.') }}%</span>
            </div>
            <h3 class="lg-kpi-value lg-mono">{{ number_format($balance['totalReceived'], 2, ',', '.') }} Kz</h3>
            <div class="lg-kpi-meta">
                <span>Pagamentos liquidados</span>
                <span class="lg-mono">Taxa de cobrança</span>
            </div>
        </article>

        <article class="glass-card lg-kpi-card">
            <div class="lg-kpi-top">
                <span class="lg-kpi-label">Volume Facturado (Previsto)</span>
                <span class="lg-pill lg-pill-gold lg-mono">{{ $balance['totalReservations'] }} res.</span>
            </div>
            <h3 class="lg-kpi-value lg-mono">{{ number_format($balance['totalExpectedRevenue'], 2, ',', '.') }} Kz</h3>
            <div class="lg-kpi-meta">
                <span>Reservas: <strong class="lg-mono">{{ number_format($balance['reservationsAmount'], 0, ',', '.') }} Kz</strong></span>
                <span>Consumos: <strong class="lg-mono">{{ number_format($balance['consumptionsAmount'], 0, ',', '.') }} Kz</strong></span>
            </div>
        </article>

        <article class="glass-card lg-kpi-card">
            <div class="lg-kpi-top">
                <span class="lg-kpi-label">Saldo Pendente</span>
                <span class="lg-pill {{ $balance['pendingBalance'] > 0 ? 'lg-pill-amber' : 'lg-pill-emerald' }}">
                    {{ $balance['pendingBalance'] > 0 ? 'Por cobrar' : 'Liquidado' }}
                </span>
            </div>
            <h3 class="lg-kpi-value lg-mono">{{ number_format($balance['pendingBalance'], 2, ',', '.') }} Kz</h3>
            <div class="lg-kpi-meta">
                <span>Diferença entre previsto e recebido</span>
            </div>
        </article>

        <article class="glass-card lg-kpi-card">
            <div class="lg-kpi-top">
                <span class="lg-kpi-label">Ocupação Actual</span>
                <span class="lg-pill lg-pill-emerald lg-mono">{{ $balance['occupiedRooms'] }}/{{ $balance['activeRooms'] }}</span>
            </div>
            <h3 class="lg-kpi-value lg-mono">{{ number_format($balance['occupancyRate'], 1, ',', '.') }}%</h3>
            <div class="lg-kpi-meta">
                <span>Quartos activos em operação</span>
            </div>
        </article>
    </section>

    {{-- General Balance Consolidated Table + Payments Breakdown by Method --}}
    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h3 class="card-title mb-0">Balanço Geral por Módulo</h3>
                        <small style="color:var(--lg-ink-muted);">Síntese consolidada dos 10 módulos operacionais e administrativos</small>
                    </div>
                    <a href="{{ route('admin.reports.general', $periodParams) }}" class="btn btn-secondary btn-sm">Exportar PDF</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Módulo</th>
                                <th class="text-end">Registos</th>
                                <th>Resumo Operacional</th>
                                <th class="text-end">Valor (Kz)</th>
                                <th class="text-end">PDF</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($moduleSummaries as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row['module'] }}</td>
                                    <td class="text-end lg-mono fw-semibold">{{ $row['count'] }}</td>
                                    <td style="font-size:0.82rem;color:var(--lg-ink-secondary);">{{ $row['summary'] }}</td>
                                    <td class="text-end lg-mono fw-semibold">
                                        @if ($row['amount'] !== null)
                                            {{ number_format((float) $row['amount'], 2, ',', '.') }} Kz
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ $row['url'] }}" class="btn btn-secondary btn-sm">PDF</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title mb-0">Receita por Método de Pagamento</h3>
                    <small style="color:var(--lg-ink-muted);">Distribuição financeira dos pagamentos liquidados</small>
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        @foreach ($paymentsByMethod as $methodRow)
                            <div class="lg-occupancy-row">
                                <div class="d-flex justify-content-between align-items-baseline gap-2">
                                    <div>
                                        <span class="fw-semibold" style="font-size:0.86rem;">{{ $methodRow['label'] }}</span>
                                        <span class="lg-mono ms-1" style="font-size:0.74rem;color:var(--lg-ink-muted);">({{ $methodRow['count'] }})</span>
                                    </div>
                                    <span class="lg-mono fw-semibold" style="font-size:0.82rem;">
                                        {{ number_format((float) $methodRow['total'], 2, ',', '.') }} Kz
                                    </span>
                                </div>
                                <div class="lg-progress-track">
                                    <div class="lg-progress-fill" style="width: {{ $methodRow['share'] }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-3 mt-3 border-top d-flex justify-content-between align-items-center" style="font-size:0.82rem;">
                        <span style="color:var(--lg-ink-muted);">Total recebido</span>
                        <strong class="lg-mono">{{ number_format($balance['totalReceived'], 2, ',', '.') }} Kz</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Individual Module Reports Grid --}}
    <div class="mb-3">
        <h3 class="mb-1" style="font-size:1.1rem;font-weight:700;">Relatórios Individuais por Módulo</h3>
        <p class="mb-0" style="color:var(--lg-ink-secondary);font-size:0.86rem;">Cada módulo dispõe do seu próprio relatório detalhado em formato PDF.</p>
    </div>

    <div class="row g-3">
        @foreach ($moduleSummaries as $mod)
            <div class="col-md-6 col-xl-4">
                <article class="glass-card glass-card-interactive p-4 h-100 d-flex flex-column justify-content-between gap-3">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                            <h4 class="mb-0" style="font-size:0.95rem;font-weight:650;">{{ $mod['title'] }}</h4>
                            <span class="lg-pill lg-pill-gold lg-mono">{{ $mod['count'] }}</span>
                        </div>
                        <p class="mb-2" style="font-size:0.83rem;color:var(--lg-ink-secondary);">{{ $mod['desc'] }}</p>
                        <div style="font-size:0.76rem;color:var(--lg-ink-muted);">{{ $mod['summary'] }}</div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ $mod['url'] }}" class="btn btn-primary btn-sm">Descarregar PDF</a>
                        @if ($mod['amount'] !== null)
                            <span class="lg-mono fw-semibold" style="font-size:0.8rem;color:var(--lg-primary);">
                                {{ number_format((float) $mod['amount'], 2, ',', '.') }} Kz
                            </span>
                        @endif
                    </div>
                </article>
            </div>
        @endforeach
    </div>
@endsection
