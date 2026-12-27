@extends('layouts.main')

@section('title', 'Mapa de Quartos — Hotel Miradouro')
@section('page_title', 'Mapa de Quartos')

@section('content')
    <div class="container-fluid px-0">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;letter-spacing:-0.02em;">Quartos</h2>
                <p class="mb-0" style="color:var(--lg-ink-secondary);">Consulte a disponibilidade por piso e gira o estado operacional dos quartos.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">Cadastrar quarto</a>
            </div>
        </div>

        @php
            $floors = $rooms->pluck('floor')->unique()->sort()->values();
            $quickStatuses = [
                '' => 'Todos os estados',
                \App\Enums\RoomStatus::Available->value => 'Disponível',
                \App\Enums\RoomStatus::Occupied->value => 'Ocupado',
                \App\Enums\RoomStatus::Cleaning->value => 'Limpeza',
                \App\Enums\RoomStatus::Maintenance->value => 'Manutenção',
            ];
            $statusValues = array_map(fn (\App\Enums\RoomStatus $status): string => $status->value, $statuses);
        @endphp

        <div class="glass-card p-3 mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                <div class="lg-filter-bar" role="group" aria-label="Filtrar por estado">
                    @foreach ($quickStatuses as $statusValue => $statusLabel)
                        <a
                            href="{{ route('admin.rooms.index', array_filter(['search' => $search, 'room_type_id' => $filters['room_type_id'] ?? null, 'status' => $statusValue ?: null])) }}"
                            class="lg-filter-pill {{ ($filters['status'] ?? '') === $statusValue ? 'is-active' : '' }}"
                        >
                            {{ $statusLabel }}
                        </a>
                    @endforeach
                </div>

                @if ($floors->isNotEmpty())
                    <div class="lg-filter-bar" data-lg-floor-pills role="group" aria-label="Filtrar por piso">
                        <button type="button" class="lg-filter-pill is-active" data-floor-filter="all">Todos os pisos</button>
                        @foreach ($floors as $floor)
                            <button type="button" class="lg-filter-pill lg-mono" data-floor-filter="{{ $floor }}">Piso {{ $floor }}</button>
                        @endforeach
                    </div>
                @endif
            </div>

            <form action="{{ route('admin.rooms.index') }}" method="GET" class="row g-3 align-items-end">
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
                    <select id="room-type-filter" name="room_type_id" class="form-control">
                        <option value="">Todos os tipos</option>
                        @foreach ($roomTypes as $roomType)
                            <option value="{{ $roomType->id }}" @selected((string) ($filters['room_type_id'] ?? '') === (string) $roomType->id)>{{ $roomType->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="room-status-filter" class="form-label">Estado</label>
                    <select id="room-status-filter" name="status" class="form-control">
                        <option value="">Todos os estados</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Limpar</a>
                </div>
            </form>
        </div>

        <form action="{{ route('admin.rooms.report') }}" method="GET" class="card mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-sm-6 col-lg-2">
                        <label for="report-room-type" class="form-label">Tipo no relatório</label>
                        <select id="report-room-type" name="room_type_id" class="form-control">
                            <option value="">Todos os tipos</option>
                            @foreach ($roomTypes as $roomType)
                                <option value="{{ $roomType->id }}">{{ $roomType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label for="report-room-status" class="form-label">Estado no relatório</label>
                        <select id="report-room-status" name="status" class="form-control">
                            <option value="">Todos os estados</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}">{{ $status->label() }}</option>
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
                        <button type="submit" class="btn btn-secondary">Gerar relatório PDF</button>
                    </div>
                </div>
            </div>
        </form>

        @if ($rooms->isEmpty())
            <div class="alert alert-info">
                Ainda não existem quartos registados. Utilize “Cadastrar quarto” para adicionar o primeiro quarto.
            </div>
        @else
            <div class="lg-room-grid" id="lg-room-map-grid">
                @foreach ($rooms as $room)
                    <div
                        class="main-grid"
                        data-room-floor="{{ $room->floor }}"
                        data-room-tile
                        data-room-number="{{ $room->room_number }}"
                        data-room-code="{{ $room->room_code }}"
                        data-room-type="{{ $room->roomType?->name ?? '—' }}"
                        data-room-status="{{ $room->status->value }}"
                        data-room-capacity="{{ $room->capacity }}"
                        data-room-price="{{ number_format((float) $room->effective_price, 2, ',', '.') }} Kz"
                        data-room-show-url="{{ route('admin.rooms.show', $room) }}"
                        data-room-edit-url="{{ route('admin.rooms.edit', $room) }}"
                        data-room-status-url="{{ route('admin.rooms.status', $room) }}"
                    >
                        <div class="grid-info glass-card glass-card-interactive lg-room-tile h-100">
                            <div class="popular-rooms">
                                <img
                                    src="{{ $room->image ? \Illuminate\Support\Facades\Storage::disk('public')->url($room->image) : asset('assest/images/roomgrid-img/pic-1.jpg') }}"
                                    alt="Quarto {{ $room->room_number }}"
                                >
                                <div class="dropdown dropstart" onclick="event.stopPropagation();">
                                    <button
                                        class="btn btn-sm"
                                        style="background:rgba(17,17,17,0.45);color:#fff;backdrop-filter:blur(8px);"
                                        type="button"
                                        data-bs-toggle="dropdown"
                                        data-bs-auto-close="outside"
                                        aria-expanded="false"
                                        aria-label="Acções para o quarto {{ $room->room_number }}"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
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
                                                        <option value="{{ $status->value }}" @selected($room->status === $status)>{{ $status->label() }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-primary btn-sm w-100">Guardar estado</button>
                                            </form>
                                        </li>
                                        @if ($room->status !== \App\Enums\RoomStatus::Inactive)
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
                                    <span class="badge" style="{{ $room->status->badgeStyle() }}">{{ $room->status->label() }}</span>
                                    <h3 class="font-w500 text-white pt-2 pb-1 m-0">
                                        <a href="{{ route('admin.rooms.show', $room) }}" onclick="event.stopPropagation();">Quarto {{ $room->room_number }}</a>
                                    </h3>
                                    <span class="font-w400 text-white lg-mono" style="font-size:0.78rem;">{{ $room->room_code }} · {{ $room->roomType?->name ?? '—' }}</span>
                                </div>
                            </div>
                            <ul class="feature-list list-unstyled mb-0">
                                <li>Piso <span class="lg-mono">{{ $room->floor }}</span></li>
                                <li>Capacidade <span class="lg-mono">{{ $room->capacity }} {{ $room->capacity === 1 ? 'hóspede' : 'hóspedes' }}</span></li>
                                <li>Por noite <span class="lg-mono">{{ number_format((float) $room->effective_price, 2, ',', '.') }} Kz</span></li>
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($rooms->hasPages())
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-4">
                    <p class="mb-2 mb-md-0" style="color:var(--lg-ink-secondary);font-size:0.85rem;">
                        A mostrar {{ $rooms->firstItem() }} a {{ $rooms->lastItem() }} de {{ $rooms->total() }} quartos
                    </p>
                    {{ $rooms->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const csrfToken = @json(csrf_token());
        const statuses = @json($statusValues);

        document.querySelectorAll('[data-floor-filter]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const floor = btn.getAttribute('data-floor-filter');
                document.querySelectorAll('[data-floor-filter]').forEach((b) => b.classList.toggle('is-active', b === btn));
                document.querySelectorAll('[data-room-floor]').forEach((tile) => {
                    tile.classList.toggle('d-none', floor !== 'all' && tile.getAttribute('data-room-floor') !== floor);
                });
            });
        });

        document.querySelectorAll('[data-room-tile]').forEach((tile) => {
            tile.addEventListener('click', () => {
                const d = tile.dataset;
                const options = statuses.map((s) => `<option value="${s}" ${s === d.roomStatus ? 'selected' : ''}>${s}</option>`).join('');
                window.lgOpenDrawer({
                    title: `Quarto ${d.roomNumber}`,
                    subtitle: `${d.roomCode} · ${d.roomType}`,
                    html: `
                        <div class="mb-4">
                            <span class="lg-pill lg-pill-gold mb-3">${d.roomStatus}</span>
                            <dl class="row mb-0" style="font-size:0.875rem;">
                                <dt class="col-5 text-muted">Categoria</dt>
                                <dd class="col-7 fw-semibold">${d.roomType}</dd>
                                <dt class="col-5 text-muted">Piso</dt>
                                <dd class="col-7 lg-mono">${d.roomFloor}</dd>
                                <dt class="col-5 text-muted">Capacidade</dt>
                                <dd class="col-7 lg-mono">${d.roomCapacity} hóspede(s)</dd>
                                <dt class="col-5 text-muted">Tarifa diária</dt>
                                <dd class="col-7 lg-mono fw-semibold">${d.roomPrice}</dd>
                            </dl>
                        </div>
                        <form action="${d.roomStatusUrl}" method="POST" class="glass-card p-3 mb-3">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="PATCH">
                            <label class="form-label">Alteração rápida de estado</label>
                            <select name="status" class="form-select mb-3">${options}</select>
                            <button type="submit" class="btn btn-primary w-100">Actualizar estado</button>
                        </form>
                        <div class="d-flex gap-2">
                            <a href="${d.roomShowUrl}" class="btn btn-secondary flex-fill">Detalhes</a>
                            <a href="${d.roomEditUrl}" class="btn btn-secondary flex-fill">Editar</a>
                        </div>
                    `
                });
            });
        });
    });
</script>
@endpush
