@extends('layouts.main')

@section('title', 'Tipos de quartos')
@section('page_title', 'Gestão de tipos de quartos')
@section('body_class', 'room-types-page')

@section('content')
    <style>
        body.room-types-page.room-type-actions-open .lg-main {
            transform: none !important;
        }
    </style>

    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <p class="mb-1">Verifique os campos indicados:</p>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="font-w500 mb-1">Tipos de quartos</h2>
                <p class="mb-0">Consulte e gira as categorias de alojamento do hotel.</p>
            </div>
            <a href="{{ route('admin.room-types.create') }}" class="btn btn-primary mt-3 mt-md-0">
                Cadastrar tipo
            </a>
        </div>

        <form action="{{ route('admin.room-types.index') }}" method="GET" class="row g-3 align-items-end mb-4">
            <div class="col-md-5">
                <label for="room-type-search" class="form-label">Pesquisar por nome</label>
                <input
                    id="room-type-search"
                    type="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    class="form-control"
                    placeholder="Nome do tipo de quarto"
                >
            </div>
            <div class="col-md-2">
                <label for="room-type-status" class="form-label">Estado</label>
                <select id="room-type-status" name="status" class="form-control">
                    <option value="">Todos os estados</option>
                    <option value="1" @selected((string) ($filters['status'] ?? '') === '1')>Activo</option>
                    <option value="0" @selected((string) ($filters['status'] ?? '') === '0')>Inactivo</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="room-type-capacity" class="form-label">Capacidade</label>
                <select id="room-type-capacity" name="capacity" class="form-control">
                    <option value="">Todas</option>
                    @foreach ($capacities as $capacity)
                        <option value="{{ $capacity }}" @selected((string) ($filters['capacity'] ?? '') === (string) $capacity)>
                            {{ $capacity }} {{ (int) $capacity === 1 ? 'pessoa' : 'pessoas' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('admin.room-types.index') }}" class="btn btn-secondary">Limpar</a>
            </div>
        </form>

        <form id="relatorio" action="{{ route('admin.room-types.report') }}" method="GET" class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">Relatório de tipos de quartos</h4>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-sm-6 col-lg-3">
                        <label for="report-room-type-name" class="form-label">Tipo de quarto</label>
                        <input id="report-room-type-name" name="name" class="form-control" placeholder="Todos os tipos">
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label for="report-room-type-status" class="form-label">Estado</label>
                        <select id="report-room-type-status" name="status" class="form-control">
                            <option value="">Todos os estados</option>
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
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
                    <div class="col-lg-3">
                        <button type="submit" class="btn btn-primary">Gerar relatório</button>
                    </div>
                </div>
            </div>
        </form>

        @if ($roomTypes->isEmpty())
            <div class="alert alert-info">
                Ainda não existem tipos de quartos registados. Utilize “Cadastrar tipo” para adicionar o primeiro.
            </div>
        @else
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Imagem</th>
                                <th>Nome</th>
                                <th>Descrição</th>
                                <th>Capacidade</th>
                                <th>Preço por noite</th>
                                <th>Estado</th>
                                <th>Data de registo</th>
                                <th class="text-end">Acções</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roomTypes as $roomType)
                                <tr>
                                    <td>{{ $roomType->id }}</td>
                                    <td>
                                        <img
                                            src="{{ $roomType->image ? \Illuminate\Support\Facades\Storage::disk('public')->url($roomType->image) : asset('assest/images/roomgrid-img/pic-1.jpg') }}"
                                            alt="Imagem de {{ $roomType->name }}"
                                            class="rounded"
                                            style="width: 64px; height: 48px; object-fit: cover;"
                                        >
                                    </td>
                                    <td>{{ $roomType->name }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($roomType->description ?: 'Sem descrição.', 70) }}</td>
                                    <td>{{ $roomType->capacity }} {{ $roomType->capacity === 1 ? 'pessoa' : 'pessoas' }}</td>
                                    <td>{{ number_format((float) $roomType->price_per_night, 2, ',', '.') }} Kz</td>
                                    <td>
                                        <span class="badge {{ $roomType->status ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $roomType->status ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td>{{ $roomType->created_at->format('d/m/Y') }}</td>
                                    <td class="text-end text-nowrap">
                                        <div class="dropdown">
                                            <button
                                                id="room-type-actions-{{ $roomType->id }}"
                                                class="btn btn-primary light sharp"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                data-room-type-actions
                                                aria-haspopup="true"
                                                aria-expanded="false"
                                                aria-label="Acções para {{ $roomType->name }}"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                                                    <circle cx="12" cy="5" r="2" fill="currentColor"/>
                                                    <circle cx="12" cy="12" r="2" fill="currentColor"/>
                                                    <circle cx="12" cy="19" r="2" fill="currentColor"/>
                                                </svg>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="room-type-actions-{{ $roomType->id }}">
                                                <li><a class="dropdown-item" href="{{ route('admin.room-types.show', $roomType) }}">Ver detalhes</a></li>
                                                <li><a class="dropdown-item" href="{{ route('admin.room-types.edit', $roomType) }}">Editar tipo de quarto</a></li>
                                                <li>
                                                    <form action="{{ route('admin.room-types.toggle-status', $roomType) }}" method="POST" onsubmit="return confirm('Deseja alterar o estado deste tipo de quarto?');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="dropdown-item {{ $roomType->status ? 'text-danger' : 'text-success' }}">
                                                            {{ $roomType->status ? 'Desactivar tipo de quarto' : 'Activar tipo de quarto' }}
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form
                                                        action="{{ route('admin.room-types.destroy', $roomType) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Tem a certeza de que deseja eliminar este tipo de quarto?');"
                                                    >
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">Eliminar</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($roomTypes->hasPages())
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                    <p class="mb-2 mb-md-0">
                        A mostrar {{ $roomTypes->firstItem() }} a {{ $roomTypes->lastItem() }} de {{ $roomTypes->total() }} tipos de quartos
                    </p>
                    {{ $roomTypes->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-room-type-actions]').forEach((button) => {
            new bootstrap.Dropdown(button, {
                popperConfig: (defaultConfig) => ({
                    ...defaultConfig,
                    strategy: 'fixed',
                    modifiers: defaultConfig.modifiers.map((modifier) => {
                        if (modifier.name !== 'flip' && modifier.name !== 'preventOverflow') {
                            return modifier;
                        }

                        return {
                            ...modifier,
                            options: {
                                ...modifier.options,
                                boundary: 'viewport',
                            },
                        };
                    }),
                }),
            });

            button.addEventListener('show.bs.dropdown', () => {
                document.body.classList.add('room-type-actions-open');
            });
            button.addEventListener('hidden.bs.dropdown', () => {
                document.body.classList.remove('room-type-actions-open');
            });
        });
    </script>
@endpush
