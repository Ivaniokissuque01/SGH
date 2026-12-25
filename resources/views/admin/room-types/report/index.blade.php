@extends('layouts.main')

@section('title', 'Relatório de tipos de quartos')
@section('page_title', 'Relatório de tipos de quartos')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="font-w500 mb-1">Relatório de tipos de quartos</h2>
                <p class="mb-0">Gerado em {{ $generatedAt->format('d/m/Y H:i') }}</p>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir relatório</button>
                <a href="{{ route('admin.room-types.index') }}" class="btn btn-secondary">Voltar à lista</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1">Total de tipos de quartos</p>
                        <h3 class="mb-0">{{ $totalRoomTypes }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1">Tipos activos</p>
                        <h3 class="mb-0">{{ $activeRoomTypes }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1">Tipos inactivos</p>
                        <h3 class="mb-0">{{ $inactiveRoomTypes }}</h3>
                    </div>
                </div>
            </div>
        </div>

        @if (!empty($filters['name']) || isset($filters['status']) || !empty($filters['start_date']) || !empty($filters['end_date']))
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Filtros aplicados</h4>
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Tipo de quarto</dt>
                        <dd class="col-sm-9">{{ $filters['name'] ?? 'Todos' }}</dd>

                        <dt class="col-sm-3">Estado</dt>
                        <dd class="col-sm-9">
                            {{ !isset($filters['status']) ? 'Todos' : ((bool) $filters['status'] ? 'Activo' : 'Inactivo') }}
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
                <h4 class="card-title mb-0">Preços e capacidades por tipo</h4>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tipo de quarto</th>
                            <th>Capacidade máxima</th>
                            <th>Preço por noite</th>
                            <th>Estado</th>
                            <th>Data de registo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roomTypes as $roomType)
                            <tr>
                                <td>{{ $roomType->id }}</td>
                                <td>{{ $roomType->name }}</td>
                                <td>{{ $roomType->capacity }} {{ $roomType->capacity === 1 ? 'pessoa' : 'pessoas' }}</td>
                                <td>{{ number_format((float) $roomType->price_per_night, 2, ',', '.') }} Kz</td>
                                <td>{{ $roomType->status ? 'Activo' : 'Inactivo' }}</td>
                                <td>{{ $roomType->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">Nenhum tipo de quarto encontrado com os filtros seleccionados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
