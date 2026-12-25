@extends('layouts.main')

@section('title', 'Editar hóspede')
@section('page_title', 'Editar hóspede')

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Editar {{ $guest->name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.guests.update', $guest) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nome completo</label>
                            <input id="name" name="name" value="{{ old('name', $guest->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="document_type" class="form-label">Tipo de documento</label>
                            <select id="document_type" name="document_type" class="form-control @error('document_type') is-invalid @enderror" required>
                                @foreach ($documentTypes as $documentType)
                                    <option value="{{ $documentType }}" @selected(old('document_type', $guest->document_type) === $documentType)>
                                        {{ $documentType }}
                                    </option>
                                @endforeach
                            </select>
                            @error('document_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="document_number" class="form-label">Número do documento</label>
                            <input id="document_number" name="document_number" value="{{ old('document_number', $guest->document_number) }}" class="form-control @error('document_number') is-invalid @enderror" required>
                            @error('document_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="phone" class="form-label">Telefone</label>
                            <input id="phone" name="phone" value="{{ old('phone', $guest->phone) }}" class="form-control @error('phone') is-invalid @enderror" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $guest->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="birth_date" class="form-label">Data de nascimento</label>
                            <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date', $guest->birth_date->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" class="form-control @error('birth_date') is-invalid @enderror" required>
                            @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nationality" class="form-label">Nacionalidade</label>
                            <input id="nationality" name="nationality" value="{{ old('nationality', $guest->nationality) }}" class="form-control @error('nationality') is-invalid @enderror" required>
                            @error('nationality')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="created_at" class="form-label">Data de registo</label>
                            <input id="created_at" value="{{ $guest->created_at->format('d/m/Y') }}" class="form-control" readonly>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    <a href="{{ route('admin.guests.show', $guest) }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
@endsection
