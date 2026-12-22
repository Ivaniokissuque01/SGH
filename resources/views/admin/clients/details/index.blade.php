@extends('layouts.main')

@section('title', 'Detalhes do cliente')
@section('page_title', 'Detalhes do cliente')
@section('body_class', 'client-theme')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Dados do cliente</h4>
            </div>
            <div class="card-body">
                <div class="d-flex guest-list mb-4">
                    <img src="{{ asset('assest/images/guest-img/pic-1.jpg') }}" alt="Foto de {{ $client->name }}">
                    <div>
                        <h4 class="m-0">{{ $client->name }}</h4>
                        <span class="text-primary">{{ $client->status === 'active' ? 'Ativo' : 'Inativo' }}</span>
                    </div>
                </div>
                <dl class="row mb-4">
                    <dt class="col-sm-3">E-mail</dt>
                    <dd class="col-sm-9">{{ $client->email }}</dd>

                    <dt class="col-sm-3">Telefone</dt>
                    <dd class="col-sm-9">{{ $client->phone ?: '—' }}</dd>
                </dl>
                <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">Voltar à lista</a>
                <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-primary">Editar cliente</a>
            </div>
        </div>
    </div>
@endsection
