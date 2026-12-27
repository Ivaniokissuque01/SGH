@extends('layouts.main')

@section('title', 'Editar perfil')
@section('page_title', 'Editar perfil')

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Editar {{ $profile->name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.profiles.update', $profile) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="name" class="form-label">Nome do perfil</label>
                            <input id="name" name="name" value="{{ old('name', $profile->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="created_at" class="form-label">Data de registo</label>
                            <input id="created_at" value="{{ $profile->created_at->format('d/m/Y') }}" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Descrição (opcional)</label>
                            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $profile->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    @if ($permissionsByModule->isNotEmpty())
                        @php
                            $checkedIds = old('permissions', $selectedPermissionIds);
                        @endphp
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
                                                        @checked(in_array($permission->id, $checkedIds, false))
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

                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    <a href="{{ route('admin.profiles.show', $profile) }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
@endsection
