@extends('layouts.main')

@section('title', 'Detalhes do quarto')
@section('page_title', 'Detalhes do quarto')

@section('content')
    <div class="container-fluid">
        @php
            $roomCapacity = $room->roomType?->capacity ?? $room->capacity;
            $roomPrice = $room->roomType?->price_per_night ?? $room->price_per_night;
        @endphp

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
                            <span>{{ $room->room_code }}</span>
                        </div>
                        <span class="badge" style="{{ $statusBadgeStyles[$room->status] ?? '' }}">{{ $room->status }}</span>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-5">Tipo de quarto</dt>
                            <dd class="col-sm-7">{{ $room->roomType?->name ?? $room->room_type ?? '—' }}</dd>

                            <dt class="col-sm-5">Piso</dt>
                            <dd class="col-sm-7">{{ $room->floor }}</dd>

                            <dt class="col-sm-5">Capacidade</dt>
                            <dd class="col-sm-7">{{ $roomCapacity ?? '—' }}@if ($roomCapacity !== null) {{ $roomCapacity === 1 ? 'hóspede' : 'hóspedes' }}@endif</dd>

                            <dt class="col-sm-5">Preço por noite</dt>
                            <dd class="col-sm-7">{{ $roomPrice !== null ? number_format((float) $roomPrice, 2, ',', '.').' Kz' : '—' }}</dd>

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
