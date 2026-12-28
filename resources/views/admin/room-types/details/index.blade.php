@extends('layouts.main')

@section('title', 'Detalhes do tipo de quarto')
@section('page_title', 'Detalhes do tipo de quarto')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="row g-0">
                <div class="col-lg-5">
                    <img
                        src="{{ $roomType->image ? \Illuminate\Support\Facades\Storage::disk('public')->url($roomType->image) : asset('assest/images/roomgrid-img/pic-1.jpg') }}"
                        alt="Imagem de {{ $roomType->name }}"
                        class="img-fluid h-100 w-100"
                        style="object-fit: cover; min-height: 280px;"
                    >
                </div>
                <div class="col-lg-7">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title mb-1">{{ $roomType->name }}</h4>
                            <span>ID {{ $roomType->id }}</span>
                        </div>
                        <span class="badge {{ $roomType->status ? 'bg-success' : 'bg-secondary' }}">
                            {{ $roomType->status ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-5">Descrição</dt>
                            <dd class="col-sm-7">{{ $roomType->description ?: 'Sem descrição.' }}</dd>

                            <dt class="col-sm-5">Capacidade máxima</dt>
                            <dd class="col-sm-7">{{ $roomType->capacity }} {{ $roomType->capacity === 1 ? 'pessoa' : 'pessoas' }}</dd>

                            <dt class="col-sm-5">Preço por noite</dt>
                            <dd class="col-sm-7">{{ number_format((float) $roomType->price_per_night, 2, ',', '.') }} Kz</dd>

                            <dt class="col-sm-5">Características</dt>
                            <dd class="col-sm-7">
                                @forelse ($roomType->features as $feature)
                                    <span class="badge bg-light text-dark">{{ $feature->name }}</span>
                                @empty
                                    Sem características registadas.
                                @endforelse
                            </dd>

                            <dt class="col-sm-5">Data de registo</dt>
                            <dd class="col-sm-7">{{ $roomType->created_at->format('d/m/Y H:i') }}</dd>

                            <dt class="col-sm-5">Última actualização</dt>
                            <dd class="col-sm-7">{{ $roomType->updated_at->format('d/m/Y H:i') }}</dd>
                        </dl>
                        <a href="{{ route('admin.room-types.edit', $roomType) }}" class="btn btn-primary">Editar tipo</a>
                        <a href="{{ route('admin.room-types.index') }}" class="btn btn-secondary">Voltar à lista</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
