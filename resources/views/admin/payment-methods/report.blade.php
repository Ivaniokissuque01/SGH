@extends('layouts.main')

@section('title', 'Relatório de métodos de pagamento')
@section('page_title', 'Relatório de métodos de pagamento')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="font-w500 mb-1">Relatório de métodos de pagamento</h2>
                <p class="mb-0">Gerado em {{ $generatedAt->format('d/m/Y H:i') }}</p>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir relatório</button>
                <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-secondary">Voltar à lista</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1">Total de métodos</p>
                        <h3 class="mb-0">{{ $totalPaymentMethods }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1">Métodos activos</p>
                        <h3 class="mb-0">{{ $activePaymentMethods }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1">Métodos inactivos</p>
                        <h3 class="mb-0">{{ $inactivePaymentMethods }}</h3>
                    </div>
                </div>
            </div>
        </div>

        @if (!empty($filters['name']) || isset($filters['active']) || !empty($filters['start_date']) || !empty($filters['end_date']))
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Filtros aplicados</h4>
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Método de pagamento</dt>
                        <dd class="col-sm-9">{{ $filters['name'] ?? 'Todos' }}</dd>

                        <dt class="col-sm-3">Estado</dt>
                        <dd class="col-sm-9">
                            {{ !isset($filters['active']) ? 'Todos' : ((bool) $filters['active'] ? 'Activo' : 'Inactivo') }}
                        </dd>

                        <dt class="col-sm-3">Registo desde</dt>
                        <dd class="col-sm-9">{{ $filters['start_date'] ?? 'Sem data inicial' }}</dd>

                        <dt class="col-sm-3">Registo até</dt>
                        <dd class="col-sm-9">{{ $filters['end_date'] ?? 'Sem data final' }}</dd>
                    </dl>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Métodos de pagamento registados</h4>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Método de pagamento</th>
                            <th>Estado</th>
                            <th>Data de registo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($paymentMethods as $paymentMethod)
                            <tr>
                                <td>{{ $paymentMethod->id }}</td>
                                <td>{{ $paymentMethod->name }}</td>
                                <td>{{ $paymentMethod->active ? 'Activo' : 'Inactivo' }}</td>
                                <td>{{ $paymentMethod->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">Nenhum método de pagamento encontrado com os filtros seleccionados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
