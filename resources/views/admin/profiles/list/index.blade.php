@extends('layouts.main')

@section('title', 'Perfis')
@section('page_title', 'Gestão de perfis')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <p class="mb-1">Verifique os campos indicados:</p>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="font-w500 mb-1">Perfis</h2>
                <p class="mb-0">Consulte e gira os perfis de acesso e respectivas permissões.</p>
            </div>
            <a href="{{ route('admin.profiles.create') }}" class="btn btn-primary mt-3 mt-md-0">Cadastrar perfil</a>
        </div>

        <form action="{{ route('admin.profiles.index') }}" method="GET" class="row g-3 align-items-end mb-4">
            <div class="col-md-8">
                <label for="profile-search" class="form-label">Pesquisar por nome ou descrição</label>
                <input id="profile-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Nome ou descrição do perfil">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('admin.profiles.index') }}" class="btn btn-secondary">Limpar</a>
            </div>
        </form>

        <form id="relatorio" action="{{ route('admin.profiles.report') }}" method="GET" class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">Relatório PDF de perfis</h4>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-sm-6 col-lg-4">
                        <label for="report-profile-name" class="form-label">Nome do perfil</label>
                        <input id="report-profile-name" name="name" class="form-control" placeholder="Todos os perfis">
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <label for="report-start-date" class="form-label">Registo desde</label>
                        <input id="report-start-date" type="date" name="start_date" class="form-control">
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <label for="report-end-date" class="form-label">Registo até</label>
                        <input id="report-end-date" type="date" name="end_date" class="form-control">
                    </div>
                    <div class="col-lg-2">
                        <button type="submit" class="btn btn-primary w-100">Gerar PDF</button>
                    </div>
                </div>
            </div>
        </form>

        @if ($profiles->isEmpty())
            <div class="alert alert-info">
                Ainda não existem perfis registados. Utilize “Cadastrar perfil” para adicionar o primeiro.
            </div>
        @else
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Slug</th>
                                <th>Descrição</th>
                                <th>Permissões</th>
                                <th>Acções</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($profiles as $profile)
                                <tr>
                                    <td>{{ $profile->id }}</td>
                                    <td>
                                        {{ $profile->name }}
                                        @if ($profile->is_system)
                                            <span class="lg-pill lg-pill-gold ms-1">Sistema</span>
                                        @endif
                                    </td>
                                    <td class="lg-mono">{{ $profile->slug }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($profile->description ?: 'Sem descrição.', 60) }}</td>
                                    <td class="lg-mono">{{ $profile->permissions_count }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            <a href="{{ route('admin.profiles.show', $profile) }}" class="btn btn-sm btn-info">Detalhes</a>
                                            <a href="{{ route('admin.profiles.edit', $profile) }}" class="btn btn-sm btn-primary">Editar</a>
                                            @unless ($profile->is_system)
                                                <form action="{{ route('admin.profiles.destroy', $profile) }}" method="POST" onsubmit="return confirm('Tem a certeza de que deseja eliminar este perfil?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                                </form>
                                            @endunless
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($profiles->hasPages())
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                    <p class="mb-2 mb-md-0">
                        A mostrar {{ $profiles->firstItem() }} a {{ $profiles->lastItem() }} de {{ $profiles->total() }} perfis
                    </p>
                    {{ $profiles->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection
