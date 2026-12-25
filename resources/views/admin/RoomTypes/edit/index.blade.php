@extends('layouts.main')

@section('title', 'Editar tipo de quarto')
@section('page_title', 'Editar tipo de quarto')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Editar tipo de quarto</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.room-types.update', $roomType) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $roomType->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Capacidade</label>
                        <input type="number" name="capacity" min="1"
                               class="form-control @error('capacity') is-invalid @enderror"
                               value="{{ old('capacity', $roomType->capacity) }}" required>
                        @error('capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Preço da diária (Kz)</label>
                        <input type="number" name="price_per_night"
                               step="0.01" min="0"
                               class="form-control @error('price_per_night') is-invalid @enderror"
                               value="{{ old('price_per_night', $roomType->price_per_night) }}" required>
                        @error('price_per_night')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $roomType->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    Actualizar
                </button>

                <a href="{{ route('admin.room-types.index') }}"
                   class="btn btn-secondary">
                    Voltar
                </a>
            </form>
        </div>
    </div>
</div>
@endsection