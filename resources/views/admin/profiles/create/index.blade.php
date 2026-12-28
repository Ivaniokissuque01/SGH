@extends('layouts.main')

@section('title', 'Cadastrar perfil')
@section('page_title', 'Cadastrar perfil')

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Novo perfil</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.profiles.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="name" class="form-label">Nome do perfil</label>
                            <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="created_at" class="form-label">Data de registo</label>
                            <input id="created_at" value="{{ now()->format('d/m/Y') }}" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Descrição (opcional)</label>
                            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    @if ($permissionsByModule->isNotEmpty())
                        <div class="mb-4">
                            <label class="form-label d-block">Permissões associadas</label>
                            <div class="row g-3">
                                @foreach ($permissionsByModule as $module => $permissions)
                                    <div class="col-md-4">
                                        <div class="glass-card p-3 h-100">
                                            <div class="fw-semibold text-uppercase mb-2" style="font-size:0.75rem;letter-spacing:0.06em;color:var(--lg-gold);">{{ $module }}</div>
                                            @foreach ($permissions as $permission)
                                                <div class="form-check mb-1">
                                                    <input
                                                        type="checkbox"
                                                        class="form-check-input"
                                                        id="perm-{{ $permission->id }}"
                                                        name="permissions[]"
                                                        value="{{ $permission->id }}"
                                                        @checked(in_array($permission->id, old('permissions', []), false))
                                                    >
                                                    <label class="form-check-label" for="perm-{{ $permission->id }}" style="font-size:0.84rem;">
                                                        {{ $permission->description ?: $permission->name }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <button type="submit" class="btn btn-primary">Cadastrar perfil</button>
                    <a href="{{ route('admin.profiles.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
@endsection
