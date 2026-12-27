@extends('layouts.main')

@section('title', 'ServiÃ§os & Consumos â€” Hotel Miradouro')
@section('page_title', 'ServiÃ§os & Consumos')

@section('content')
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

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;letter-spacing:-0.02em;">ServiÃ§os & Consumos</h2>
                <p class="mb-0" style="color:var(--lg-ink-secondary);">CatÃ¡logo de serviÃ§os e consumos associados a reservas.</p>
            </div>
            <a href="{{ route('admin.service-consumptions.create') }}" class="btn btn-primary">+ Registar consumo</a>
        </div>

        <details class="card mb-4">
            <summary class="card-header" style="cursor:pointer;">Cadastrar serviÃ§o ou reserva</summary>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <h3 class="h5">Novo serviÃ§o</h3>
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
                                    <label for="service-unit-price" class="form-label">PreÃ§o unitÃ¡rio (Kz)</label>
                                    <input id="service-unit-price" type="number" name="unit_price" value="{{ old('unit_price') }}" class="form-control @error('unit_price') is-invalid @enderror" min="0" step="0.01" required>
                                    @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Guardar serviÃ§o</button>
                        </form>
                    </div>
                    <div class="col-lg-6">
                        <h3 class="h5">Nova referÃªncia de reserva</h3>
                        @if ($guests->isEmpty())
                            <p class="text-muted">Registe primeiro um hÃ³spede para associar a reserva.</p>
                            <a href="{{ route('admin.guests.create') }}" class="btn btn-secondary">Cadastrar hÃ³spede</a>
                        @else
                            <form action="{{ route('admin.reservations.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="reservation-code" class="form-label">CÃ³digo da reserva</label>
                                    <input id="reservation-code" name="code" value="{{ old('code') }}" class="form-control @error('code') is-invalid @enderror" required maxlength="30">
                                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="reservation-guest" class="form-label">HÃ³spede</label>
                                    <select id="reservation-guest" name="guest_id" class="form-select @error('guest_id') is-invalid @enderror" required>
                                        <option value="">Seleccione um hÃ³spede</option>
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

        <h3 class="h5 mb-3">CatÃ¡logo de serviÃ§os</h3>
        @if ($services->isEmpty())
            <div class="alert alert-info">Ainda nÃ£o existem serviÃ§os. Utilize o formulÃ¡rio acima para cadastrar o primeiro.</div>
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
                    <h3 class="card-title mb-0">Reservas disponÃ­veis para consumo</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>CÃ³digo da reserva</th>
                                <th>HÃ³spede</th>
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
                            <th>HÃ³spede</th>
                            <th>ServiÃ§o</th>
                            <th>Qtd.</th>
                            <th>PreÃ§o unitÃ¡rio aplicado</th>
                            <th>Data / Hora</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">AcÃ§Ãµes</th>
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
                                <td colspan="8" class="text-center py-4 text-muted">Ainda nÃ£o existem consumos registados.</td>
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
