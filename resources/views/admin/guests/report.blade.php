@extends('layouts.main')

@section('title', 'Relatório de hóspedes')
@section('page_title', 'Relatório de hóspedes')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="font-w500 mb-1">Relatório de hóspedes</h2>
                <p class="mb-0">Gerado em {{ $generatedAt->format('d/m/Y H:i') }}</p>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir relatório</button>
                <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">Voltar à lista</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1">Total de hóspedes</p>
                        <h3 class="mb-0">{{ $totalGuests }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1">Nacionalidades distintas</p>
                        <h3 class="mb-0">{{ $nationalitiesCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

        @if (!empty($filters['search']) || !empty($filters['document_type']) || !empty($filters['nationality']) || !empty($filters['start_date']) || !empty($filters['end_date']))
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Filtros aplicados</h4>
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Pesquisa</dt>
                        <dd class="col-sm-9">{{ $filters['search'] ?? 'Todos' }}</dd>

                        <dt class="col-sm-3">Tipo de documento</dt>
                        <dd class="col-sm-9">{{ $filters['document_type'] ?? 'Todos' }}</dd>

                        <dt class="col-sm-3">Nacionalidade</dt>
                        <dd class="col-sm-9">{{ $filters['nationality'] ?? 'Todas' }}</dd>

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
                <h4 class="card-title mb-0">Hóspedes registados</h4>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Tipo de documento</th>
                            <th>Documento</th>
                            <th>Telefone</th>
                            <th>E-mail</th>
                            <th>Data de nascimento</th>
                            <th>Nacionalidade</th>
                            <th>Data de registo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($guests as $guest)
                            <tr>
                                <td>{{ $guest->id }}</td>
                                <td>{{ $guest->name }}</td>
                                <td>{{ $guest->document_type }}</td>
                                <td>{{ $guest->document_number }}</td>
                                <td>{{ $guest->phone }}</td>
                                <td>{{ $guest->email }}</td>
                                <td>{{ $guest->birth_date->format('d/m/Y') }}</td>
                                <td>{{ $guest->nationality }}</td>
                                <td>{{ $guest->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">Nenhum hóspede encontrado com os filtros seleccionados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
