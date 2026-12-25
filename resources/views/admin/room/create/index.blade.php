@extends('layouts.main')

@section('title', 'Cadastrar quarto')
@section('page_title', 'Cadastrar quarto')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Novo quarto</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="room_number" class="form-label">Número do quarto</label>
                            <input id="room_number" name="room_number" value="{{ old('room_number') }}" class="form-control @error('room_number') is-invalid @enderror" required>
                            @error('room_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="room_type" class="form-label">Tipo de quarto</label>
                            <input id="room_type" name="room_type" value="{{ old('room_type') }}" class="form-control @error('room_type') is-invalid @enderror" required>
                            @error('room_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="floor" class="form-label">Piso</label>
                            <input id="floor" type="number" min="0" name="floor" value="{{ old('floor', 0) }}" class="form-control @error('floor') is-invalid @enderror" required>
                            @error('floor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="capacity" class="form-label">Capacidade (hóspedes)</label>
                            <input id="capacity" type="number" min="1" max="255" name="capacity" value="{{ old('capacity', 1) }}" class="form-control @error('capacity') is-invalid @enderror" required>
                            @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="price_per_night" class="form-label">Preço por noite (Kz)</label>
                            <input id="price_per_night" type="number" min="0" step="0.01" name="price_per_night" value="{{ old('price_per_night') }}" class="form-control @error('price_per_night') is-invalid @enderror" required>
                            @error('price_per_night')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="image" class="form-label">Imagem (opcional)</label>
                            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('image') is-invalid @enderror">
                            <small class="form-text text-muted">JPG, PNG ou WEBP; máximo de 5 MB.</small>
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="created_at" class="form-label">Data de registo</label>
                            <input id="created_at" value="{{ now()->format('d/m/Y') }}" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Descrição (opcional)</label>
                            <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Cadastrar quarto</button>
                    <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
@endsection
