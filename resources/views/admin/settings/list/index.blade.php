@extends('layouts.main')

@section('title', 'Definições & Perfil — Hotel Miradouro')
@section('page_title', 'Definições & Perfil')

@section('content')
    <div class="mb-4">
        <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;letter-spacing:-0.02em;">Definições da Unidade</h2>
        <p class="mb-0" style="color:var(--lg-ink-secondary);">Parâmetros institucionais do Hotel Miradouro e perfis de acesso do sistema.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Identificação do Hotel</h3>
                </div>
                <div class="card-body">
                    <form onsubmit="event.preventDefault(); window.lgShowToast('Definições do Hotel Miradouro guardadas com sucesso.');">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="hotel-name">Nome da Unidade</label>
                                <input id="hotel-name" class="form-control" value="Hotel Miradouro">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="hotel-nif">NIF (Angola)</label>
                                <input id="hotel-nif" class="form-control lg-mono" value="5417089241">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label" for="hotel-address">Morada</label>
                                <input id="hotel-address" class="form-control" value="Avenida 4 de Fevereiro, Marginal de Luanda, Angola">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="hotel-currency">Moeda Principal</label>
                                <input id="hotel-currency" class="form-control lg-mono" value="Kz (AOA)" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="hotel-checkin">Hora Padrão de Check-in</label>
                                <input id="hotel-checkin" type="time" class="form-control lg-mono" value="14:00">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="hotel-checkout">Hora Padrão de Check-out</label>
                                <input id="hotel-checkout" type="time" class="form-control lg-mono" value="12:00">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Guardar Definições</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Perfis de Acesso</h3>
                    <a href="{{ route('admin.profiles.index') }}" class="btn btn-secondary btn-sm">Gerir Perfis</a>
                </div>
                <div class="card-body">
                    @forelse ($profiles as $profile)
                        <div class="d-flex justify-content-between align-items-start py-2 border-bottom">
                            <div>
                                <div class="fw-semibold">{{ $profile->name }}</div>
                                <small style="color:var(--lg-ink-muted);">{{ $profile->description ?: 'Sem descrição.' }}</small>
                            </div>
                            <span class="lg-pill lg-pill-gold lg-mono">#{{ $profile->id }}</span>
                        </div>
                    @empty
                        <p class="mb-3" style="color:var(--lg-ink-muted);font-size:0.86rem;">
                            Ainda não existem perfis registados na base de dados.
                        </p>
                        <a href="{{ route('admin.profiles.create') }}" class="btn btn-primary btn-sm">Criar primeiro perfil</a>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
