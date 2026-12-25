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
                    <span>ID {{ $guest->id }}</span>
                </div>
                <span class="badge bg-primary">{{ $guest->nationality }}</span>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Nome completo</dt>
                    <dd class="col-sm-8">{{ $guest->name }}</dd>

                    <dt class="col-sm-4">Tipo de documento</dt>
                    <dd class="col-sm-8">{{ $guest->document_type }}</dd>

                    <dt class="col-sm-4">Número do documento</dt>
                    <dd class="col-sm-8">{{ $guest->document_number }}</dd>

                    <dt class="col-sm-4">Telefone</dt>
                    <dd class="col-sm-8">{{ $guest->phone }}</dd>

                    <dt class="col-sm-4">E-mail</dt>
                    <dd class="col-sm-8">{{ $guest->email }}</dd>

                    <dt class="col-sm-4">Data de nascimento</dt>
                    <dd class="col-sm-8">{{ $guest->birth_date->format('d/m/Y') }}</dd>

                    <dt class="col-sm-4">Nacionalidade</dt>
                    <dd class="col-sm-8">{{ $guest->nationality }}</dd>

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
