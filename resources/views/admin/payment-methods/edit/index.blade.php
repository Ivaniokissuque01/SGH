@extends('layouts.main')

@section('title', 'Editar método de pagamento')
@section('page_title', 'Editar método de pagamento')

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Editar {{ $paymentMethod->name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.payment-methods.update', $paymentMethod) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-5 mb-3">
                            <label for="name" class="form-label">Nome do método de pagamento</label>
                            <input id="name" name="name" value="{{ old('name', $paymentMethod->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="code" class="form-label">Código (opcional)</label>
                            <input id="code" name="code" value="{{ old('code', $paymentMethod->code) }}" class="form-control lg-mono @error('code') is-invalid @enderror">
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="active" class="form-label">Estado</label>
                            <select id="active" name="active" class="form-control @error('active') is-invalid @enderror" required>
                                <option value="1" @selected((string) old('active', (int) $paymentMethod->active) === '1')>Activo</option>
                                <option value="0" @selected((string) old('active', (int) $paymentMethod->active) === '0')>Inactivo</option>
                            </select>
                            @error('active')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-2 mb-3 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input id="requires_reference" type="checkbox" name="requires_reference" value="1" class="form-check-input" @checked(old('requires_reference', $paymentMethod->requires_reference))>
                                <label for="requires_reference" class="form-check-label">Exige ref.</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    <a href="{{ route('admin.payment-methods.show', $paymentMethod) }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
@endsection
