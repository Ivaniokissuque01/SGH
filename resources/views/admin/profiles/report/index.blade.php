@extends('layouts.main')

@section('title', 'Relatório de perfis')
@section('page_title', 'Relatório de perfis')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="font-w500 mb-1">Relatório de perfis</h2>
                <p class="mb-0">Gerado em {{ $generatedAt->format('d/m/Y H:i') }}</p>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir relatório</button>
                <a href="{{ route('admin.profiles.index') }}" class="btn btn-secondary">Voltar à lista</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1">Total de perfis</p>
                        <h3 class="mb-0">{{ $totalProfiles }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1">Perfis com descrição</p>
                        <h3 class="mb-0">{{ $profilesWithDescription }}</h3>
                    </div>
                </div>
            </div>
        </div>

        @if (!empty($filters['name']) || !empty($filters['start_date']) || !empty($filters['end_date']))
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Filtros aplicados</h4>
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Nome do perfil</dt>
                        <dd class="col-sm-9">{{ $filters['name'] ?? 'Todos' }}</dd>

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
                <h4 class="card-title mb-0">Perfis registados</h4>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Data de registo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($profiles as $profile)
                            <tr>
                                <td>{{ $profile->id }}</td>
                                <td>{{ $profile->name }}</td>
                                <td>{{ $profile->description ?: 'Sem descrição.' }}</td>
                                <td>{{ $profile->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">Nenhum perfil encontrado com os filtros seleccionados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
