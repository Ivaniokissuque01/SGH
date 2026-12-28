@extends('layouts.main')

@section('title', 'Editar tipo de quarto')
@section('page_title', 'Editar tipo de quarto')

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Editar {{ $roomType->name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.room-types.update', $roomType) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="name" class="form-label">Nome do tipo de quarto</label>
                            <input id="name" name="name" value="{{ old('name', $roomType->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Estado</label>
                            <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="1" @selected((string) old('status', (int) $roomType->status) === '1')>Activo</option>
                                <option value="0" @selected((string) old('status', (int) $roomType->status) === '0')>Inactivo</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="capacity" class="form-label">Capacidade máxima</label>
                            <input id="capacity" type="number" min="1" name="capacity" value="{{ old('capacity', $roomType->capacity) }}" class="form-control @error('capacity') is-invalid @enderror" required>
                            @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="price_per_night" class="form-label">Preço por noite (Kz)</label>
                            <input id="price_per_night" type="number" min="0.01" step="0.01" name="price_per_night" value="{{ old('price_per_night', $roomType->price_per_night) }}" class="form-control @error('price_per_night') is-invalid @enderror" required>
                            @error('price_per_night')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="image" class="form-label">Substituir imagem (opcional)</label>
                            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('image') is-invalid @enderror">
                            <small class="form-text text-muted">JPG, PNG ou WEBP; máximo de 2 MB.</small>
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Descrição (opcional)</label>
                            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $roomType->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 mb-3">
                            <fieldset>
                                <legend class="form-label">Características (opcional)</legend>
                                @php($selectedFeatureIds = is_array(old('feature_ids')) ? old('feature_ids') : $roomType->features->modelKeys())
                                @forelse ($features as $feature)
                                    <div class="form-check form-check-inline">
                                        <input
                                            id="feature-{{ $feature->id }}"
                                            type="checkbox"
                                            name="feature_ids[]"
                                            value="{{ $feature->id }}"
                                            class="form-check-input @error('feature_ids') is-invalid @enderror"
                                            @checked(in_array($feature->id, $selectedFeatureIds))
                                        >
                                        <label for="feature-{{ $feature->id }}" class="form-check-label">{{ $feature->name }}</label>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">Não existem características disponíveis. Execute o seeder de características para as carregar.</p>
                                @endforelse
                                @error('feature_ids')<div class="text-danger small">{{ $message }}</div>@enderror
                                @error('feature_ids.*')<div class="text-danger small">{{ $message }}</div>@enderror
                            </fieldset>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="created_at" class="form-label">Data de registo</label>
                            <input id="created_at" value="{{ $roomType->created_at->format('d/m/Y') }}" class="form-control" readonly>
                        </div>
                    </div>
                    @if ($roomType->image)
                        <div class="mb-3">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($roomType->image) }}" alt="Imagem actual de {{ $roomType->name }}" class="img-fluid rounded" style="max-height: 220px;">
                        </div>
                    @endif
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    <a href="{{ route('admin.room-types.show', $roomType) }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
@endsection
