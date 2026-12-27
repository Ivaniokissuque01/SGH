@extends('layouts.main')

@section('title', 'Editar serviço')
@section('page_title', 'Editar serviço')

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Editar {{ $service->name }} (<span class="lg-mono">{{ $service->service_code }}</span>)</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.services.update', $service) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nome do serviço</label>
                            <input id="name" name="name" value="{{ old('name', $service->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="category" class="form-label">Categoria</label>
                            <input id="category" name="category" list="service-categories" value="{{ old('category', $service->category) }}" class="form-control @error('category') is-invalid @enderror" required>
                            <datalist id="service-categories">
                                @foreach ($suggestedCategories as $category)
                                    <option value="{{ $category }}">
                                @endforeach
                            </datalist>
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="unit_price" class="form-label">Preço unitário (Kz)</label>
                            <input id="unit_price" type="number" step="0.01" min="0.01" name="unit_price" value="{{ old('unit_price', $service->unit_price) }}" class="form-control lg-mono @error('unit_price') is-invalid @enderror" required>
                            <small class="form-text text-muted">Não altera consumos já lançados.</small>
                            @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Descrição (opcional)</label>
                            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input id="is_taxable" type="checkbox" name="is_taxable" value="1" class="form-check-input" @checked(old('is_taxable', $service->is_taxable))>
                                <label for="is_taxable" class="form-check-label">Sujeito a IVA</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input id="active" type="checkbox" name="active" value="1" class="form-check-input" @checked(old('active', $service->active))>
                                <label for="active" class="form-check-label">Serviço activo</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    <a href="{{ route('admin.services.show', $service) }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
@endsection
