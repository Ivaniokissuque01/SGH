@extends('layouts.main')

@section('title', 'Detalhes do tipo de quarto')
@section('page_title', 'Detalhes do tipo de quarto')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Dados do tipo de quarto</h4>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong>Nome:</strong>
                    <p>{{ $roomType->name }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Capacidade:</strong>
                    <p>{{ $roomType->capacity }} pessoas</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Preço da diária:</strong>
                    <p>{{ number_format($roomType->price_per_night, 2, ',', '.') }} Kz</p>
                </div>

                <div class="col-md-12 mb-3">
                    <strong>Descrição:</strong>
                    <p>{{ $roomType->description ?: 'Sem descrição' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Data de cadastro:</strong>
                    <p>{{ $roomType->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <a href="{{ route('admin.room-types.edit', $roomType) }}"
               class="btn btn-warning">
                Editar
            </a>

            <a href="{{ route('admin.room-types.index') }}"
               class="btn btn-secondary">
                Voltar
            </a>
        </div>
    </div>
</div>
@endsection