@extends('layouts.main')

@section('title', 'Check-in / Check-out — Hotel Miradouro')
@section('page_title', 'Check-in / Check-out')

@section('content')
    @php
        $checkins = [
            ['code' => 'MRD-2051', 'guest' => 'Eng.º Mateus Kassoma', 'room' => '501 · Suite Presidencial', 'eta' => '14:30', 'balance' => '840.000 Kz', 'status' => 'Aguarda Chegada'],
            ['code' => 'MRD-2052', 'guest' => 'Dra. Esperança Tchindombe', 'room' => '402 · Deluxe Vista Baía', 'eta' => '15:00', 'balance' => '435.000 Kz', 'status' => 'Aguarda Chegada'],
            ['code' => 'MRD-2053', 'guest' => 'João Paulo Ndalu', 'room' => '214 · Standard', 'eta' => '16:15', 'balance' => '190.000 Kz', 'status' => 'Pronto'],
        ];
        $checkouts = [
            ['code' => 'MRD-2019', 'guest' => 'Carla Sofia Benguela', 'room' => '308 · Suite Executiva', 'etd' => '11:00', 'balance' => '0 Kz', 'status' => 'Liquidado'],
            ['code' => 'MRD-2024', 'guest' => 'António Sebastião Kiala', 'room' => '206 · Deluxe Vista Baía', 'etd' => '12:00', 'balance' => '145.000 Kz', 'status' => 'Saldo Pendente'],
        ];
    @endphp

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;letter-spacing:-0.02em;">Recepção — Entradas e Saídas</h2>
            <p class="mb-0" style="color:var(--lg-ink-secondary);">Controlo operacional de check-in e check-out em tempo real.</p>
        </div>
        <button type="button" class="btn btn-primary" data-lg-open-reservation>+ Nova Reserva</button>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Chegadas de Hoje</h3>
                    <span class="lg-pill lg-pill-emerald lg-mono">{{ count($checkins) }} previstas</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Hóspede</th>
                                <th>Quarto</th>
                                <th>Hora</th>
                                <th class="text-end">Acção</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($checkins as $row)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $row['guest'] }}</div>
                                        <div class="lg-mono" style="font-size:0.74rem;color:var(--lg-ink-muted);">{{ $row['code'] }} · {{ $row['balance'] }}</div>
                                    </td>
                                    <td>{{ $row['room'] }}</td>
                                    <td class="lg-mono">{{ $row['eta'] }}</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-primary btn-sm" onclick="this.textContent='Check-in Feito';this.disabled=true;window.lgShowToast('Check-in confirmado para {{ $row['guest'] }}.');">
                                            Check-in
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Partidas de Hoje</h3>
                    <span class="lg-pill lg-pill-amber lg-mono">{{ count($checkouts) }} previstas</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Hóspede</th>
                                <th>Quarto</th>
                                <th>Saldo</th>
                                <th class="text-end">Acção</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($checkouts as $row)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $row['guest'] }}</div>
                                        <div class="lg-mono" style="font-size:0.74rem;color:var(--lg-ink-muted);">{{ $row['code'] }} · {{ $row['etd'] }}</div>
                                    </td>
                                    <td>{{ $row['room'] }}</td>
                                    <td class="lg-mono fw-semibold">{{ $row['balance'] }}</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-secondary btn-sm" onclick="this.textContent='Concluído';this.disabled=true;window.lgShowToast('Check-out concluído para {{ $row['guest'] }}.');">
                                            Check-out
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
