@extends('layouts.main')

@section('title', 'Cadastrar tipo de quarto')
@section('page_title', 'Cadastrar tipo de quarto')

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Novo tipo de quarto</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.room-types.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="name" class="form-label">Nome do tipo de quarto</label>
                            <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Estado</label>
                            <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="1" @selected((string) old('status', '1') === '1')>Activo</option>
                                <option value="0" @selected((string) old('status', '1') === '0')>Inactivo</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="capacity" class="form-label">Capacidade máxima</label>
                            <input id="capacity" type="number" min="1" name="capacity" value="{{ old('capacity', 1) }}" class="form-control @error('capacity') is-invalid @enderror" required>
                            @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="price_per_night" class="form-label">Preço por noite (Kz)</label>
                            <input id="price_per_night" type="number" min="0.01" step="0.01" name="price_per_night" value="{{ old('price_per_night') }}" class="form-control @error('price_per_night') is-invalid @enderror" required>
                            @error('price_per_night')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="image" class="form-label">Imagem (opcional)</label>
                            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('image') is-invalid @enderror">
                            <small class="form-text text-muted">JPG, PNG ou WEBP; máximo de 2 MB.</small>
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Descrição (opcional)</label>
                            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label for="features" class="form-label">Características (opcional)</label>
                            <textarea id="features" name="features" rows="3" class="form-control @error('features') is-invalid @enderror">{{ old('features') }}</textarea>
                            @error('features')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="created_at" class="form-label">Data de registo</label>
                            <input id="created_at" value="{{ now()->format('d/m/Y') }}" class="form-control" readonly>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Cadastrar tipo</button>
                    <a href="{{ route('admin.room-types.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
@endsection
