@extends('layouts.main')

@section('title', 'Serviços & Consumos — Hotel Miradouro')
@section('page_title', 'Serviços & Consumos')

@section('content')
<<<<<<< HEAD
    <div class="container-fluid px-0">
=======
    <div class="container-fluid">
>>>>>>> 42bcb412844b9343fbd974fa383b0d1f0bc42935
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
<<<<<<< HEAD
=======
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
>>>>>>> 42bcb412844b9343fbd974fa383b0d1f0bc42935

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;letter-spacing:-0.02em;">Serviços & Consumos</h2>
<<<<<<< HEAD
                <p class="mb-0" style="color:var(--lg-ink-secondary);">Catálogo real de serviços adicionais e consumos lançados nas contas das reservas.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.services.report') }}" class="btn btn-secondary">Relatório Serviços (PDF)</a>
                <a href="{{ route('admin.consumptions.index') }}" class="btn btn-secondary">Histórico de Consumos</a>
                <a href="{{ route('admin.consumptions.create') }}" class="btn btn-secondary">+ Lançar Consumo</a>
                <a href="{{ route('admin.services.create') }}" class="btn btn-primary">+ Novo Serviço</a>
            </div>
        </div>

        {{-- Filtros do catálogo --}}
        <form action="{{ route('admin.services.index') }}" method="GET" class="glass-card p-3 mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="service-search" class="form-label">Pesquisar serviço</label>
                    <input id="service-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Código, nome ou categoria">
                </div>
                <div class="col-md-3">
                    <label for="service-category" class="form-label">Categoria</label>
                    <select id="service-category" name="category" class="form-control">
                        <option value="">Todas</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="service-active" class="form-label">Estado</label>
                    <select id="service-active" name="active" class="form-control">
                        <option value="">Todos</option>
                        <option value="1" @selected(($filters['active'] ?? '') === '1')>Activos</option>
                        <option value="0" @selected(($filters['active'] ?? '') === '0')>Inactivos</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Limpar</a>
                </div>
            </div>
        </form>

        {{-- Tabela do catálogo de serviços --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Catálogo de Serviços</h3>
                <span class="lg-pill lg-pill-gold lg-mono">{{ $services->total() }} serviços</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Serviço</th>
                            <th>Categoria</th>
                            <th>Preço Unitário</th>
                            <th>IVA</th>
                            <th>Consumos</th>
                            <th>Estado</th>
                            <th class="text-end">Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $service)
                            <tr>
                                <td class="lg-mono">{{ $service->service_code }}</td>
                                <td class="fw-semibold">{{ $service->name }}</td>
                                <td><span class="lg-pill lg-pill-slate">{{ $service->category }}</span></td>
                                <td class="lg-mono fw-semibold">{{ number_format((float) $service->unit_price, 2, ',', '.') }} Kz</td>
                                <td>{{ $service->is_taxable ? 'Sim' : 'Isento' }}</td>
                                <td class="lg-mono">{{ $service->consumptions_count }}</td>
                                <td>
                                    <span class="lg-pill {{ $service->active ? 'lg-pill-emerald' : 'lg-pill-crimson' }}">
                                        {{ $service->active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1 flex-wrap justify-content-end">
                                        <a href="{{ route('admin.services.show', $service) }}" class="btn btn-sm btn-info">Detalhes</a>
                                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-primary">Editar</a>
                                        <form action="{{ route('admin.services.toggle-status', $service) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-secondary">{{ $service->active ? 'Desactivar' : 'Activar' }}</button>
                                        </form>
                                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Tem a certeza de que deseja eliminar este serviço?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">Ainda não existem serviços registados. Utilize “+ Novo Serviço” para adicionar o primeiro.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($services->hasPages())
                <div class="card-footer">{{ $services->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>

        {{-- Consumos recentes lançados nas reservas --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h3 class="card-title mb-0">Consumos Registados por Reserva</h3>
                    <small style="color:var(--lg-ink-muted);">Total acumulado: <strong class="lg-mono">{{ number_format($totalConsumptionsAmount, 2, ',', '.') }} Kz</strong> · Reservas activas: <strong class="lg-mono">{{ $activeReservationsCount }}</strong></small>
                </div>
                <a href="{{ route('admin.consumptions.report') }}" class="btn btn-secondary btn-sm">Relatório Consumos (PDF)</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Reserva</th>
                            <th>Hóspede</th>
                            <th>Quarto</th>
                            <th>Serviço</th>
                            <th>Qtd.</th>
                            <th>Preço Unit.</th>
                            <th>Data / Hora</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($consumptions as $consumption)
                            <tr>
                                <td class="lg-mono fw-semibold">{{ $consumption->reservation?->reservation_code ?? '—' }}</td>
                                <td>{{ $consumption->reservation?->guest?->name ?? '—' }}</td>
                                <td class="lg-mono">{{ $consumption->reservationRoom?->room?->room_number ?? 'Geral' }}</td>
                                <td>{{ $consumption->service?->name ?? '—' }}</td>
                                <td class="lg-mono">{{ $consumption->quantity }}</td>
                                <td class="lg-mono">{{ number_format((float) $consumption->unit_price, 2, ',', '.') }} Kz</td>
                                <td class="lg-mono">{{ $consumption->consumed_at->format('d/m/Y H:i') }}</td>
                                <td class="lg-mono text-end fw-bold">{{ number_format((float) $consumption->total_price, 2, ',', '.') }} Kz</td>
                                <td class="text-end">
                                    <form action="{{ route('admin.consumptions.destroy', $consumption) }}" method="POST" onsubmit="return confirm('Remover este consumo e recalcular o total da reserva?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Remover</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">Ainda não existem consumos registados nas reservas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($consumptions->hasPages())
                <div class="card-footer">{{ $consumptions->links('pagination::bootstrap-5') }}</div>
            @endif
=======
                <p class="mb-0" style="color:var(--lg-ink-secondary);">Catálogo de serviços e consumos associados a reservas.</p>
            </div>
            <a href="{{ route('admin.service-consumptions.create') }}" class="btn btn-primary">+ Registar consumo</a>
>>>>>>> 42bcb412844b9343fbd974fa383b0d1f0bc42935
        </div>

        <details class="card mb-4">
            <summary class="card-header" style="cursor:pointer;">Cadastrar serviço ou reserva</summary>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <h3 class="h5">Novo serviço</h3>
                        <form action="{{ route('admin.services.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="service-name" class="form-label">Nome</label>
                                <input id="service-name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required maxlength="255">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label for="service-category" class="form-label">Categoria</label>
                                    <input id="service-category" name="category" value="{{ old('category') }}" class="form-control @error('category') is-invalid @enderror" required maxlength="100">
                                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-5">
                                    <label for="service-unit-price" class="form-label">Preço unitário (Kz)</label>
                                    <input id="service-unit-price" type="number" name="unit_price" value="{{ old('unit_price') }}" class="form-control @error('unit_price') is-invalid @enderror" min="0" step="0.01" required>
                                    @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Guardar serviço</button>
                        </form>
                    </div>
                    <div class="col-lg-6">
                        <h3 class="h5">Nova referência de reserva</h3>
                        @if ($guests->isEmpty())
                            <p class="text-muted">Registe primeiro um hóspede para associar a reserva.</p>
                            <a href="{{ route('admin.guests.create') }}" class="btn btn-secondary">Cadastrar hóspede</a>
                        @else
                            <form action="{{ route('admin.reservations.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="reservation-code" class="form-label">Código da reserva</label>
                                    <input id="reservation-code" name="code" value="{{ old('code') }}" class="form-control @error('code') is-invalid @enderror" required maxlength="30">
                                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="reservation-guest" class="form-label">Hóspede</label>
                                    <select id="reservation-guest" name="guest_id" class="form-select @error('guest_id') is-invalid @enderror" required>
                                        <option value="">Seleccione um hóspede</option>
                                        @foreach ($guests as $guest)
                                            <option value="{{ $guest->id }}" @selected((string) old('guest_id') === (string) $guest->id)>{{ $guest->name }} (ID {{ $guest->id }})</option>
                                        @endforeach
                                    </select>
                                    @error('guest_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Guardar reserva</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </details>

        <h3 class="h5 mb-3">Catálogo de serviços</h3>
        @if ($services->isEmpty())
            <div class="alert alert-info">Ainda não existem serviços. Utilize o formulário acima para cadastrar o primeiro.</div>
        @else
            <div class="lg-kpi-grid mb-4">
                @foreach ($services as $service)
                    <article class="glass-card glass-card-interactive p-3 d-flex flex-column justify-content-between gap-2">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <span class="lg-pill lg-pill-slate">{{ $service->category }}</span>
                            <span class="lg-pill {{ $service->active ? 'lg-pill-emerald' : 'lg-pill-slate' }}">{{ $service->active ? 'Activo' : 'Inactivo' }}</span>
                        </div>
                        <h4 class="mb-0" style="font-size:0.92rem;font-weight:650;">{{ $service->name }}</h4>
                        <div class="lg-mono fw-bold" style="font-size:1.05rem;color:var(--lg-gold);">{{ number_format((float) $service->unit_price, 2, ',', '.') }} Kz</div>
                    </article>
                @endforeach
            </div>
        @endif

        @if ($reservations->isNotEmpty())
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title mb-0">Reservas disponíveis para consumo</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Código da reserva</th>
                                <th>Hóspede</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reservations as $reservation)
                                <tr>
                                    <td class="lg-mono">{{ $reservation->id }}</td>
                                    <td class="lg-mono fw-semibold">{{ $reservation->code }}</td>
                                    <td>{{ $reservation->guest->name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Consumos registados por reserva</h3>
                <span class="lg-mono" style="font-size:0.82rem;color:var(--lg-ink-muted);">{{ $consumptions->total() }} registos</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Reserva</th>
                            <th>Hóspede</th>
                            <th>Serviço</th>
                            <th>Qtd.</th>
                            <th>Preço unitário aplicado</th>
                            <th>Data / Hora</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($consumptions as $consumption)
                            <tr>
                                <td class="lg-mono fw-semibold">{{ $consumption->reservation->code }} <span class="text-muted">(ID {{ $consumption->reservation_id }})</span></td>
                                <td>{{ $consumption->reservation->guest->name }}</td>
                                <td>{{ $consumption->service->name }} <span class="text-muted">(ID {{ $consumption->service_id }})</span></td>
                                <td class="lg-mono">{{ $consumption->quantity }}</td>
                                <td class="lg-mono">{{ number_format((float) $consumption->unit_price, 2, ',', '.') }} Kz</td>
                                <td class="lg-mono">{{ $consumption->consumed_at->format('d/m/Y H:i') }}</td>
                                <td class="text-end lg-mono fw-semibold">{{ number_format($consumption->quantity * (float) $consumption->unit_price, 2, ',', '.') }} Kz</td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end flex-wrap gap-1">
                                        <a href="{{ route('admin.service-consumptions.show', $consumption) }}" class="btn btn-sm btn-info">Detalhes</a>
                                        <a href="{{ route('admin.service-consumptions.edit', $consumption) }}" class="btn btn-sm btn-primary">Editar</a>
                                        <form action="{{ route('admin.service-consumptions.destroy', $consumption) }}" method="POST" onsubmit="return confirm('Eliminar este consumo?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Ainda não existem consumos registados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($consumptions->hasPages())
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                <p class="mb-2 mb-md-0">A mostrar {{ $consumptions->firstItem() }} a {{ $consumptions->lastItem() }} de {{ $consumptions->total() }} consumos</p>
                {{ $consumptions->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
