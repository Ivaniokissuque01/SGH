@extends('layouts.main')

@section('title', 'Detalhes do método de pagamento')
@section('page_title', 'Detalhes do método de pagamento')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">{{ $paymentMethod->name }}</h4>
                    <span class="lg-mono">{{ $paymentMethod->code ?: 'ID '.$paymentMethod->id }}</span>
                </div>
                <span class="badge {{ $paymentMethod->active ? 'bg-success' : 'bg-secondary' }}">
                    {{ $paymentMethod->active ? 'Activo' : 'Inactivo' }}
                </span>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Nome</dt>
                    <dd class="col-sm-8">{{ $paymentMethod->name }}</dd>

                    <dt class="col-sm-4">Código</dt>
                    <dd class="col-sm-8 lg-mono">{{ $paymentMethod->code ?: '—' }}</dd>

                    <dt class="col-sm-4">Exige referência</dt>
                    <dd class="col-sm-8">{{ $paymentMethod->requires_reference ? 'Sim' : 'Não' }}</dd>

                    <dt class="col-sm-4">Estado</dt>
                    <dd class="col-sm-8">{{ $paymentMethod->active ? 'Activo' : 'Inactivo' }}</dd>

                    <dt class="col-sm-4">Data de registo</dt>
                    <dd class="col-sm-8">{{ $paymentMethod->created_at->format('d/m/Y H:i') }}</dd>

                    <dt class="col-sm-4">Última actualização</dt>
                    <dd class="col-sm-8">{{ $paymentMethod->updated_at->format('d/m/Y H:i') }}</dd>
                </dl>
                <a href="{{ route('admin.payment-methods.edit', $paymentMethod) }}" class="btn btn-primary">Editar método</a>
                <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-secondary">Voltar à lista</a>
            </div>
        </div>
    </div>
@endsection
