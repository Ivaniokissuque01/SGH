@extends('layouts.main')

@section('title', 'Detalhes do quarto')
@section('page_title', 'Detalhes do quarto')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="row g-0">
                <div class="col-lg-5">
                    <img
                        src="{{ $room->image ? \Illuminate\Support\Facades\Storage::disk('public')->url($room->image) : asset('assest/images/roomgrid-img/pic-1.jpg') }}"
                        alt="Quarto {{ $room->room_number }}"
                        class="img-fluid h-100 w-100"
                        style="object-fit: cover; min-height: 280px;"
                    >
                </div>
                <div class="col-lg-7">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title mb-1">Quarto {{ $room->room_number }}</h4>
                            <span class="lg-mono">{{ $room->room_code }}</span>
                        </div>
                        <span class="badge" style="{{ $room->status->badgeStyle() }}">{{ $room->status->label() }}</span>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-5">Tipo de quarto</dt>
                            <dd class="col-sm-7">{{ $room->roomType?->name ?? '—' }}</dd>

                            <dt class="col-sm-5">Piso</dt>
                            <dd class="col-sm-7">{{ $room->floor }}</dd>

                            <dt class="col-sm-5">Capacidade</dt>
                            <dd class="col-sm-7">{{ $room->capacity }} {{ $room->capacity === 1 ? 'hóspede' : 'hóspedes' }}</dd>

                            <dt class="col-sm-5">Tarifa efectiva por noite</dt>
                            <dd class="col-sm-7 lg-mono">
                                {{ number_format((float) $room->effective_price, 2, ',', '.') }} Kz
                                @if ($room->price_per_night_override === null)
                                    <small class="text-muted">(herdada da categoria)</small>
                                @endif
                            </dd>

                            <dt class="col-sm-5">Data de registo</dt>
                            <dd class="col-sm-7">{{ $room->created_at->format('d/m/Y') }}</dd>

                            <dt class="col-sm-5">Descrição</dt>
                            <dd class="col-sm-7">{{ $room->description ?: 'Sem descrição.' }}</dd>
                        </dl>
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-primary">Editar quarto</a>
                        <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Voltar à grelha</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
