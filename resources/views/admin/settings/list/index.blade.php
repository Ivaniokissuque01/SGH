@extends('layouts.main')

@section('title', 'Definições')
@section('page_title', 'Definições')

@section('content')
    <div class="mb-4">
        <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;letter-spacing:-0.02em;">Definições da Unidade</h2>
        <p class="mb-0" style="color:var(--lg-ink-secondary);">Parâmetros institucionais de {{ $settingsData['name'] }}.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Identificação do Hotel</h3>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="hotel-name">Nome da Unidade</label>
                                <input id="hotel-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $settingsData['name']) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="hotel-nif">NIF (Angola)</label>
                                <input id="hotel-nif" name="tax_id" class="form-control lg-mono @error('tax_id') is-invalid @enderror" value="{{ old('tax_id', $settingsData['tax_id']) }}">
                                @error('tax_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-8">
                                <label class="form-label" for="hotel-address">Morada</label>
                                <input id="hotel-address" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $settingsData['address']) }}" required>
                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="hotel-currency">Moeda Principal</label>
                                <input id="hotel-currency" class="form-control lg-mono" value="{{ $settingsData['currency'] }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="hotel-checkin">Hora Padrão de Check-in</label>
                                <input id="hotel-checkin" name="check_in_time" type="time" class="form-control lg-mono @error('check_in_time') is-invalid @enderror" value="{{ old('check_in_time', $settingsData['check_in_time']) }}" required>
                                @error('check_in_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="hotel-checkout">Hora Padrão de Check-out</label>
                                <input id="hotel-checkout" name="check_out_time" type="time" class="form-control lg-mono @error('check_out_time') is-invalid @enderror" value="{{ old('check_out_time', $settingsData['check_out_time']) }}" required>
                                @error('check_out_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Guardar Definições</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
