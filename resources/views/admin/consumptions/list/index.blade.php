@extends('layouts.main')

@section('title', 'Histórico de Consumos')
@section('page_title', 'Histórico de Consumos')

@section('content')
    <div class="container-fluid px-0">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;">Histórico de Consumos</h2>
                <p class="mb-0" style="color:var(--lg-ink-secondary);">Total filtrado: <strong class="lg-mono">{{ number_format($totalAmount, 2, ',', '.') }} Kz</strong></p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Catálogo de Serviços</a>
                <a href="{{ route('admin.consumptions.report', request()->query()) }}" class="btn btn-secondary">Exportar PDF</a>
                <a href="{{ route('admin.consumptions.create') }}" class="btn btn-primary">+ Lançar Consumo</a>
            </div>
        </div>

        <form action="{{ route('admin.consumptions.index') }}" method="GET" class="glass-card p-3 mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="cons-search" class="form-label">Pesquisar</label>
                    <input id="cons-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Código da reserva, hóspede ou serviço">
                </div>
                <div class="col-md-3">
                    <label for="cons-service" class="form-label">Serviço</label>
                    <select id="cons-service" name="service_id" class="form-control">
                        <option value="">Todos</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" @selected((string) ($filters['service_id'] ?? '') === (string) $service->id)>{{ $service->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="cons-start" class="form-label">Desde</label>
                    <input id="cons-start" type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label for="cons-end" class="form-label">Até</label>
                    <input id="cons-end" type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="form-control">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">OK</button>
                </div>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Reserva</th>
                            <th>Hóspede</th>
                            <th>Quarto</th>
                            <th>Serviço</th>
                            <th>Qtd.</th>
                            <th>Preço Unit.</th>
                            <th>Data / Hora</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($consumptions as $consumption)
                            <tr>
                                <td class="lg-mono fw-semibold">{{ $consumption->reservation?->reservation_code ?? '—' }}</td>
                                <td>{{ $consumption->reservation?->guest?->name ?? '—' }}</td>
                                <td class="lg-mono">{{ $consumption->reservationRoom?->room?->room_number ?? 'Geral' }}</td>
                                <td>{{ $consumption->service?->name ?? '—' }}</td>
                                <td class="lg-mono">{{ $consumption->quantity }}</td>
                                <td class="lg-mono">{{ number_format((float) $consumption->unit_price, 2, ',', '.') }} Kz</td>
                                <td class="lg-mono">{{ $consumption->consumed_at->format('d/m/Y H:i') }}</td>
                                <td class="lg-mono text-end fw-bold">{{ number_format((float) $consumption->total_price, 2, ',', '.') }} Kz</td>
                                <td class="text-end">
                                    @include('admin.partials.row-actions', [
                                        'label' => 'Consumo '.$consumption->service?->name,
                                        'items' => [
                                            [
                                                'label' => 'Remover consumo',
                                                'url' => route('admin.consumptions.destroy', $consumption),
                                                'method' => 'DELETE',
                                                'class' => 'text-danger',
                                                'confirmation' => 'Remover este consumo e recalcular o total da reserva?',
                                            ],
                                        ],
                                    ])
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center py-4">Nenhum consumo encontrado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($consumptions->hasPages())
                <div class="card-footer">{{ $consumptions->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>
    </div>
@endsection
