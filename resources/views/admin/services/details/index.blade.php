@extends('layouts.main')

@section('title', 'Detalhes do serviço')
@section('page_title', 'Detalhes do serviço')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">{{ $service->name }}</h4>
                    <span class="lg-mono">{{ $service->service_code }}</span>
                </div>
                <span class="lg-pill {{ $service->active ? 'lg-pill-emerald' : 'lg-pill-crimson' }}">
                    {{ $service->active ? 'Activo' : 'Inactivo' }}
                </span>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Categoria</dt>
                    <dd class="col-sm-8">{{ $service->category }}</dd>

                    <dt class="col-sm-4">Preço unitário actual</dt>
                    <dd class="col-sm-8 lg-mono fw-semibold">{{ number_format((float) $service->unit_price, 2, ',', '.') }} Kz</dd>

                    <dt class="col-sm-4">Sujeito a IVA</dt>
                    <dd class="col-sm-8">{{ $service->is_taxable ? 'Sim' : 'Isento' }}</dd>

                    <dt class="col-sm-4">Quantidade total consumida</dt>
                    <dd class="col-sm-8 lg-mono">{{ $totalQuantity }}</dd>

                    <dt class="col-sm-4">Receita acumulada</dt>
                    <dd class="col-sm-8 lg-mono fw-semibold">{{ number_format($totalRevenue, 2, ',', '.') }} Kz</dd>

                    <dt class="col-sm-4">Descrição</dt>
                    <dd class="col-sm-8">{{ $service->description ?: 'Sem descrição.' }}</dd>
                </dl>
                <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-primary">Editar serviço</a>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Voltar à lista</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Últimos consumos deste serviço</h4>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Reserva</th>
                            <th>Hóspede</th>
                            <th>Quarto</th>
                            <th>Qtd.</th>
                            <th>Preço aplicado</th>
                            <th>Data</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($service->consumptions as $consumption)
                            <tr>
                                <td class="lg-mono">{{ $consumption->reservation?->reservation_code ?? '—' }}</td>
                                <td>{{ $consumption->reservation?->guest?->name ?? '—' }}</td>
                                <td class="lg-mono">{{ $consumption->reservationRoom?->room?->room_number ?? 'Geral' }}</td>
                                <td class="lg-mono">{{ $consumption->quantity }}</td>
                                <td class="lg-mono">{{ number_format((float) $consumption->unit_price, 2, ',', '.') }} Kz</td>
                                <td class="lg-mono">{{ $consumption->consumed_at->format('d/m/Y H:i') }}</td>
                                <td class="lg-mono text-end fw-semibold">{{ number_format((float) $consumption->total_price, 2, ',', '.') }} Kz</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-4">Ainda não existem consumos para este serviço.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
