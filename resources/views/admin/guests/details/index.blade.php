@extends('layouts.main')

@section('title', 'Detalhes do hóspede')
@section('page_title', 'Detalhes do hóspede')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">{{ $guest->name }}</h4>
                    <span class="lg-mono">{{ $guest->guest_code }}</span>
                </div>
                <div class="d-flex gap-2">
                    <span class="lg-pill {{ $guest->type === \App\Enums\GuestType::Corporate ? 'lg-pill-gold' : 'lg-pill-slate' }}">{{ $guest->type->label() }}</span>
                    <span class="lg-pill {{ $guest->status === \App\Enums\EntityStatus::Active ? 'lg-pill-emerald' : 'lg-pill-crimson' }}">{{ $guest->status->label() }}</span>
                </div>
            </div>
            <div class="card-body">
                <dl class="row">
                    @if ($guest->company_name)
                        <dt class="col-sm-4">Empresa</dt>
                        <dd class="col-sm-8">{{ $guest->company_name }}</dd>
                    @endif

                    @if ($guest->tax_id)
                        <dt class="col-sm-4">NIF</dt>
                        <dd class="col-sm-8 lg-mono">{{ $guest->tax_id }}</dd>
                    @endif

                    <dt class="col-sm-4">Tipo de documento</dt>
                    <dd class="col-sm-8">{{ $guest->document_type?->label() ?? '—' }}</dd>

                    <dt class="col-sm-4">Número do documento</dt>
                    <dd class="col-sm-8 lg-mono">{{ $guest->document_number ?: '—' }}</dd>

                    <dt class="col-sm-4">Telefone</dt>
                    <dd class="col-sm-8">{{ $guest->phone }}</dd>

                    <dt class="col-sm-4">E-mail</dt>
                    <dd class="col-sm-8">{{ $guest->email ?: '—' }}</dd>

                    <dt class="col-sm-4">Data de nascimento</dt>
                    <dd class="col-sm-8">{{ $guest->birth_date?->format('d/m/Y') ?? '—' }}</dd>

                    <dt class="col-sm-4">Nacionalidade</dt>
                    <dd class="col-sm-8">{{ $guest->nationality ?: '—' }}</dd>

                    <dt class="col-sm-4">Morada</dt>
                    <dd class="col-sm-8">{{ $guest->address ?: '—' }}</dd>

                    <dt class="col-sm-4">Observações</dt>
                    <dd class="col-sm-8">{{ $guest->notes ?: '—' }}</dd>

                    <dt class="col-sm-4">Data de registo</dt>
                    <dd class="col-sm-8">{{ $guest->created_at->format('d/m/Y H:i') }}</dd>

                    <dt class="col-sm-4">Última actualização</dt>
                    <dd class="col-sm-8">{{ $guest->updated_at->format('d/m/Y H:i') }}</dd>
                </dl>
                <a href="{{ route('admin.guests.edit', $guest) }}" class="btn btn-primary">Editar hóspede</a>
                <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">Voltar à lista</a>
            </div>
        </div>
    </div>
@endsection
