@extends('layouts.main')

@section('title', 'Novo serviço')
@section('page_title', 'Cadastrar serviço')

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Novo serviço no catálogo</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.services.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nome do serviço</label>
                            <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="category" class="form-label">Categoria</label>
                            <input id="category" name="category" list="service-categories" value="{{ old('category') }}" class="form-control @error('category') is-invalid @enderror" required>
                            <datalist id="service-categories">
                                @foreach ($suggestedCategories as $category)
                                    <option value="{{ $category }}">
                                @endforeach
                            </datalist>
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="unit_price" class="form-label">Preço unitário (Kz)</label>
                            <input id="unit_price" type="number" step="0.01" min="0.01" name="unit_price" value="{{ old('unit_price') }}" class="form-control lg-mono @error('unit_price') is-invalid @enderror" required>
                            @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Descrição (opcional)</label>
                            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input id="is_taxable" type="checkbox" name="is_taxable" value="1" class="form-check-input" @checked(old('is_taxable', true))>
                                <label for="is_taxable" class="form-check-label">Sujeito a IVA</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input id="active" type="checkbox" name="active" value="1" class="form-check-input" @checked(old('active', true))>
                                <label for="active" class="form-check-label">Serviço activo</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Cadastrar serviço</button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
@endsection
