@extends('layouts.main')

@section('title', 'Lista de quartos')
@section('page_title', 'Gestão de quartos')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="font-w500 mb-1">Quartos</h2>
                <p class="mb-0">Consulte e gira os quartos do hotel.</p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">Cadastrar quarto</a>
            </div>
        </div>

        <form action="{{ route('admin.rooms.index') }}" method="GET" class="row g-3 align-items-end mb-3">
            <div class="col-md-5">
                <label for="room-search" class="form-label">Pesquisar quarto</label>
                <input
                    id="room-search"
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Código ou número do quarto"
                >
            </div>
            <div class="col-md-3">
                <label for="room-type-filter" class="form-label">Tipo de quarto</label>
                <select id="room-type-filter" name="room_type" class="form-control">
                    <option value="">Todos os tipos</option>
                    @foreach ($roomTypes as $roomType)
                        <option value="{{ $roomType->name }}" @selected(($filters['room_type'] ?? '') === $roomType->name)>{{ $roomType->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="room-status-filter" class="form-label">Estado</label>
                <select id="room-status-filter" name="status" class="form-control">
                    <option value="">Todos os estados</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Limpar</a>
            </div>
        </form>

        <form action="{{ route('admin.rooms.report') }}" method="GET" class="row g-3 align-items-end mb-4">
            <div class="col-sm-6 col-lg-2">
                <label for="report-room-type" class="form-label">Tipo no relatório</label>
                <select id="report-room-type" name="room_type" class="form-control">
                    <option value="">Todos os tipos</option>
                    @foreach ($roomTypes as $roomType)
                        <option value="{{ $roomType->name }}">{{ $roomType->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label for="report-room-status" class="form-label">Estado no relatório</label>
                <select id="report-room-status" name="status" class="form-control">
                    <option value="">Todos os estados</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}">{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label for="report-start-date" class="form-label">Registo desde</label>
                <input id="report-start-date" type="date" name="start_date" class="form-control">
            </div>
            <div class="col-sm-6 col-lg-2">
                <label for="report-end-date" class="form-label">Registo até</label>
                <input id="report-end-date" type="date" name="end_date" class="form-control">
            </div>
            <div class="col-lg-4">
                <button type="submit" class="btn btn-primary">Gerar relatório PDF</button>
            </div>
        </form>

        @if ($rooms->isEmpty())
            <div class="alert alert-info">
                Ainda não existem quartos registados. Utilize “Cadastrar quarto” para adicionar o primeiro quarto.
            </div>
        @else
            <div class="d-flex flex-wrap">
                @foreach ($rooms as $room)
                    @php
                        $roomCapacity = $room->roomType?->capacity ?? $room->capacity;
                        $roomPrice = $room->roomType?->price_per_night ?? $room->price_per_night;
                    @endphp
                    <div class="main-grid px-2">
                        <div class="grid-info h-100">
                            <div class="popular-rooms">
                                <img
                                    src="{{ $room->image ? \Illuminate\Support\Facades\Storage::disk('public')->url($room->image) : asset('assest/images/roomgrid-img/pic-1.jpg') }}"
                                    alt="Quarto {{ $room->room_number }}"
                                >
                                <div class="dropdown dropstart">
                                    <button
                                        class="btn btn-link text-white"
                                        type="button"
                                        data-bs-toggle="dropdown"
                                        data-bs-auto-close="outside"
                                        aria-expanded="false"
                                        aria-label="Acções para o quarto {{ $room->room_number }}"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <circle cx="12" cy="5" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="19" r="2"/>
                                        </svg>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="{{ route('admin.rooms.show', $room) }}">Ver detalhes</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.rooms.edit', $room) }}">Editar quarto</a></li>
                                        <li>
                                            <form action="{{ route('admin.rooms.status', $room) }}" method="POST" class="px-3 py-2">
                                                @csrf
                                                @method('PATCH')
                                                <label for="room-status-{{ $room->id }}" class="form-label">Alterar estado</label>
                                                <select id="room-status-{{ $room->id }}" name="status" class="form-control form-control-sm mb-2">
                                                    @foreach ($statuses as $status)
                                                        <option value="{{ $status }}" @selected($room->status === $status)>{{ $status }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-primary btn-sm w-100">Guardar estado</button>
                                            </form>
                                        </li>
                                        @if ($room->status !== \App\Models\Room::STATUS_INACTIVE)
                                            <li>
                                                <form action="{{ route('admin.rooms.deactivate', $room) }}" method="POST" onsubmit="return confirm('Tem a certeza de que deseja desactivar este quarto?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="dropdown-item text-danger">Desactivar quarto</button>
                                                </form>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                                <div class="content">
                                    <span class="badge" style="{{ $statusBadgeStyles[$room->status] ?? '' }}">{{ $room->status }}</span>
                                    <h3 class="font-w500 text-white pt-3 pb-2 m-0">
                                        <a href="{{ route('admin.rooms.show', $room) }}">Quarto {{ $room->room_number }}</a>
                                    </h3>
                                    <span class="font-w400 text-white">{{ $room->room_code }} · {{ $room->roomType?->name ?? $room->room_type ?? '—' }}</span>
                                </div>
                            </div>
                            <ul class="feature-list list-unstyled mt-3 mb-0">
                                <li>Piso <span>{{ $room->floor }}</span></li>
                                <li>Capacidade <span>{{ $roomCapacity ?? '—' }}@if ($roomCapacity !== null) {{ $roomCapacity === 1 ? 'hóspede' : 'hóspedes' }}@endif</span></li>
                                <li>Por noite <span>{{ $roomPrice !== null ? number_format((float) $roomPrice, 2, ',', '.').' Kz' : '—' }}</span></li>
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($rooms->hasPages())
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                    <p class="mb-2 mb-md-0">
                        A mostrar {{ $rooms->firstItem() }} a {{ $rooms->lastItem() }} de {{ $rooms->total() }} quartos
                    </p>
                    {{ $rooms->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection
