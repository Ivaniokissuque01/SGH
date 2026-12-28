@extends('layouts.main')

@section('title', 'Detalhes do perfil')
@section('page_title', 'Detalhes do perfil')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">{{ $profile->name }}</h4>
                    <span class="lg-mono">{{ $profile->slug }}</span>
                </div>
                @if ($profile->is_system)
                    <span class="lg-pill lg-pill-gold">Perfil de sistema</span>
                @endif
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Nome do perfil</dt>
                    <dd class="col-sm-8">{{ $profile->name }}</dd>

                    <dt class="col-sm-4">Descrição</dt>
                    <dd class="col-sm-8" style="white-space: pre-line;">{{ $profile->description ?: 'Sem descrição.' }}</dd>

                    <dt class="col-sm-4">Permissões ({{ $profile->permissions->count() }})</dt>
                    <dd class="col-sm-8">
                        @forelse ($profile->permissions as $permission)
                            <span class="lg-pill lg-pill-slate me-1 mb-1">{{ $permission->description ?: $permission->name }}</span>
                        @empty
                            <span class="text-muted">Nenhuma permissão atribuída.</span>
                        @endforelse
                    </dd>

                    <dt class="col-sm-4">Data de registo</dt>
                    <dd class="col-sm-8">{{ $profile->created_at->format('d/m/Y H:i') }}</dd>

                    <dt class="col-sm-4">Última actualização</dt>
                    <dd class="col-sm-8">{{ $profile->updated_at->format('d/m/Y H:i') }}</dd>
                </dl>
                <a href="{{ route('admin.profiles.edit', $profile) }}" class="btn btn-primary">Editar perfil</a>
                <a href="{{ route('admin.profiles.index') }}" class="btn btn-secondary">Voltar à lista</a>
            </div>
        </div>
    </div>
@endsection
