@extends('layouts.main')

@section('title', 'Check-in / Check-out')
@section('page_title', 'Check-in / Check-out')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;letter-spacing:-0.02em;">Recepção — Entradas e Saídas</h2>
            <p class="mb-0" style="color:var(--lg-ink-secondary);">Reservas com chegada ou partida prevista para hoje.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.checkin.report') }}" class="btn btn-secondary">Gerar relatório PDF</a>
            @if (auth()->user()->hasPermission('reservations.manage'))
                <a href="{{ route('admin.reservations.index') }}#new-reservation" class="btn btn-primary">+ Nova Reserva</a>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Chegadas de Hoje</h3>
                    <span class="lg-pill lg-pill-emerald lg-mono">{{ $arrivals->count() }} previstas</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Hóspede</th>
                                <th>Quarto</th>
                                <th>Hora</th>
                                <th>Total</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($arrivals as $row)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $row['guest'] }}</div>
                                        <div class="lg-mono" style="font-size:0.74rem;color:var(--lg-ink-muted);">{{ $row['code'] }} · {{ $row['document'] }}</div>
                                    </td>
                                    <td>{{ $row['room'] }} · {{ $row['room_type'] }}</td>
                                    <td class="lg-mono">{{ $row['time'] }}</td>
                                    <td class="lg-mono">{{ $row['amount'] }}</td>
                                    <td><span class="lg-pill {{ $row['status_value'] === \App\Enums\ReservationStatus::Confirmed->value ? 'lg-pill-emerald' : 'lg-pill-amber' }}">{{ $row['status'] }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Não há chegadas previstas para hoje.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Partidas de Hoje</h3>
                    <span class="lg-pill lg-pill-amber lg-mono">{{ $departures->count() }} previstas</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Hóspede</th>
                                <th>Quarto</th>
                                <th>Hora</th>
                                <th>Saldo</th>
                                <th>Pagamento</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($departures as $row)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $row['guest'] }}</div>
                                        <div class="lg-mono" style="font-size:0.74rem;color:var(--lg-ink-muted);">{{ $row['code'] }} · {{ $row['document'] }}</div>
                                    </td>
                                    <td>{{ $row['room'] }} · {{ $row['room_type'] }}</td>
                                    <td class="lg-mono">{{ $row['time'] }}</td>
                                    <td class="lg-mono fw-semibold">{{ $row['balance'] }}</td>
                                    <td><span class="lg-pill {{ $row['status'] === 'Liquidado' ? 'lg-pill-emerald' : 'lg-pill-amber' }}">{{ $row['status'] }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Não há partidas previstas para hoje.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
