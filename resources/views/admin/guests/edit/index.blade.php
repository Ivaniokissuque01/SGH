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
                        <div class="col-md-3 mb-3">
                            <label for="type" class="form-label">Tipo de registo</label>
                            <select id="type" name="type" class="form-control @error('type') is-invalid @enderror" required>
                                @foreach ($guestTypes as $guestType)
                                    <option value="{{ $guestType->value }}" @selected(old('type', $guest->type->value) === $guestType->value)>
                                        {{ $guestType->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nome completo / Contacto</label>
                            <input id="name" name="name" value="{{ old('name', $guest->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="status" class="form-label">Estado</label>
                            <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $guest->status->value) === $status->value)>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="company_name" class="form-label">Empresa (obrigatório se Empresa)</label>
                            <input id="company_name" name="company_name" value="{{ old('company_name', $guest->company_name) }}" class="form-control @error('company_name') is-invalid @enderror">
                            @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tax_id" class="form-label">NIF (obrigatório se Empresa)</label>
                            <input id="tax_id" name="tax_id" value="{{ old('tax_id', $guest->tax_id) }}" class="form-control lg-mono @error('tax_id') is-invalid @enderror">
                            @error('tax_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="document_type" class="form-label">Tipo de documento</label>
                            <select id="document_type" name="document_type" class="form-control @error('document_type') is-invalid @enderror">
                                <option value="">Opcional</option>
                                @foreach ($documentTypes as $documentType)
                                    <option value="{{ $documentType->value }}" @selected(old('document_type', $guest->document_type?->value) === $documentType->value)>
                                        {{ $documentType->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('document_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="document_number" class="form-label">Número do documento</label>
                            <input id="document_number" name="document_number" value="{{ old('document_number', $guest->document_number) }}" class="form-control @error('document_number') is-invalid @enderror">
                            @error('document_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="phone" class="form-label">Telefone</label>
                            <input id="phone" name="phone" value="{{ old('phone', $guest->phone) }}" class="form-control @error('phone') is-invalid @enderror" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="email" class="form-label">E-mail (opcional)</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $guest->email) }}" class="form-control @error('email') is-invalid @enderror">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="birth_date" class="form-label">Data de nascimento (opcional)</label>
                            <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date', $guest->birth_date?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" class="form-control @error('birth_date') is-invalid @enderror">
                            @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="nationality" class="form-label">Nacionalidade (opcional)</label>
                            <input id="nationality" name="nationality" value="{{ old('nationality', $guest->nationality) }}" class="form-control @error('nationality') is-invalid @enderror">
                            @error('nationality')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="address" class="form-label">Morada (opcional)</label>
                            <input id="address" name="address" value="{{ old('address', $guest->address) }}" class="form-control @error('address') is-invalid @enderror">
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label for="notes" class="form-label">Observações (opcional)</label>
                            <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $guest->notes) }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    <a href="{{ route('admin.guests.show', $guest) }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
@endsection
