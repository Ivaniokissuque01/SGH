@extends('layouts.main')

@section('title', 'Reservas')
@section('page_title', 'Reservas')

@section('content')
    <div class="container-fluid px-0">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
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
                <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;letter-spacing:-0.02em;">Gestão de Reservas</h2>
                <p class="mb-0" style="color:var(--lg-ink-secondary);">Registe, pesquise e acompanhe as reservas da unidade.</p>
            </div>
            <a href="#new-reservation" class="btn btn-primary">+ Nova Reserva</a>
        </div>

        <section id="new-reservation" class="card mb-4">
            <div class="card-header">
                <h3 class="card-title mb-0">Nova Reserva</h3>
            </div>
            <div class="card-body">
                @if ($guests->isEmpty())
                    <div class="alert alert-warning">
                        Registe primeiro um hóspede activo para poder criar uma reserva.
                        <a href="{{ route('admin.guests.create') }}" class="alert-link">Cadastrar hóspede</a>
                    </div>
                @endif
                @if ($rooms->isEmpty())
                    <div class="alert alert-warning">
                        Não existem quartos disponíveis.
                        <a href="{{ route('admin.rooms.create') }}" class="alert-link">Cadastrar quarto</a>
                    </div>
                @endif

                <form action="{{ route('admin.reservations.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="reservation-guest" class="form-label">Hóspede</label>
                            <select id="reservation-guest" name="guest_id" class="form-select @error('guest_id') is-invalid @enderror" required>
                                <option value="">Seleccione um hóspede</option>
                                @foreach ($guests as $guest)
                                    <option value="{{ $guest->id }}" @selected((string) old('guest_id') === (string) $guest->id)>
                                        {{ $guest->name }} — {{ $guest->guest_code }}
                                    </option>
                                @endforeach
                            </select>
                            @error('guest_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="reservation-room" class="form-label">Quarto</label>
                            <select id="reservation-room" name="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
                                <option value="">Seleccione um quarto</option>
                                @foreach ($rooms as $room)
                                    <option value="{{ $room->id }}" @selected((string) old('room_id') === (string) $room->id)>
                                        Quarto {{ $room->room_number }} — {{ $room->roomType->name }} · {{ number_format((float) $room->effective_price, 2, ',', '.') }} Kz/noite
                                    </option>
                                @endforeach
                            </select>
                            @error('room_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="reservation-check-in" class="form-label">Check-in</label>
                            <input id="reservation-check-in" type="date" name="check_in_date" value="{{ old('check_in_date', now()->toDateString()) }}" min="{{ now()->toDateString() }}" class="form-control @error('check_in_date') is-invalid @enderror" required>
                            @error('check_in_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="reservation-check-out" class="form-label">Check-out</label>
                            <input id="reservation-check-out" type="date" name="check_out_date" value="{{ old('check_out_date', now()->addDay()->toDateString()) }}" min="{{ now()->addDay()->toDateString() }}" class="form-control @error('check_out_date') is-invalid @enderror" required>
                            @error('check_out_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="reservation-adults" class="form-label">Adultos</label>
                            <input id="reservation-adults" type="number" name="adults" value="{{ old('adults', 1) }}" min="1" max="20" class="form-control @error('adults') is-invalid @enderror" required>
                            @error('adults')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="reservation-children" class="form-label">Crianças</label>
                            <input id="reservation-children" type="number" name="children" value="{{ old('children', 0) }}" min="0" max="20" class="form-control @error('children') is-invalid @enderror">
                            @error('children')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <hr>
                            <h4 class="h6">Pagamento agora (opcional)</h4>
                            <p class="small text-muted mb-0">
                                Pode registar um sinal/parcela ou deixar o pagamento para depois.
                                Registo manual de teste: não confirma transacções bancárias/TPA nem emite documento fiscal.
                            </p>
                        </div>
                        @if ($paymentMethods->isEmpty())
                            <div class="col-12">
                                <div class="alert alert-warning mb-0">
                                    Não há métodos de pagamento activos. Pode guardar a reserva e registar o pagamento mais tarde.
                                </div>
                            </div>
                        @else
                            <div class="col-md-4">
                                <label for="reservation-payment-method" class="form-label">Método de pagamento</label>
                                <select id="reservation-payment-method" name="payment_method_id" class="form-select @error('payment_method_id') is-invalid @enderror">
                                    <option value="">Não registar pagamento agora</option>
                                    @foreach ($paymentMethods as $paymentMethod)
                                        <option value="{{ $paymentMethod->id }}" @selected((string) old('payment_method_id') === (string) $paymentMethod->id)>
                                            {{ $paymentMethod->name }}{{ $paymentMethod->requires_reference ? ' · referência obrigatória' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('payment_method_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="reservation-payment-amount" class="form-label">Montante pago (Kz)</label>
                                <input id="reservation-payment-amount" type="number" name="payment_amount" value="{{ old('payment_amount') }}" min="0.01" step="0.01" class="form-control @error('payment_amount') is-invalid @enderror">
                                @error('payment_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="reservation-payment-reference" class="form-label">Referência</label>
                                <input id="reservation-payment-reference" name="reference" value="{{ old('reference') }}" maxlength="100" class="form-control @error('reference') is-invalid @enderror">
                                @error('reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-primary mt-3" @disabled($guests->isEmpty() || $rooms->isEmpty())>Guardar Reserva</button>
                </form>
            </div>
        </section>

        <form action="{{ route('admin.reservations.index') }}" method="GET" class="glass-card p-3 mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-7">
                    <label for="reservation-search" class="form-label">Pesquisar reserva</label>
                    <input id="reservation-search" type="search" name="search" value="{{ $filters['search'] }}" class="form-control" placeholder="Código, hóspede ou quarto">
                </div>
                <div class="col-md-3">
                    <label for="reservation-status" class="form-label">Estado</label>
                    <select id="reservation-status" name="status" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">Limpar</a>
                </div>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Hóspede</th>
                            <th>Quarto</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Noites</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th class="text-end">Serviços</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reservations as $reservation)
                            @php($reservationRoom = $reservation->reservationRooms->first())
                            <tr>
                                <td class="lg-mono fw-semibold">{{ $reservation->code ?? $reservation->reservation_code }}</td>
                                <td>{{ $reservation->guest->name }}</td>
                                <td>
                                    @if ($reservationRoom)
                                        Quarto {{ $reservationRoom->room->room_number }} — {{ $reservationRoom->room->roomType->name }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="lg-mono">{{ $reservation->check_in_date->format('d/m/Y') }}</td>
                                <td class="lg-mono">{{ $reservation->check_out_date->format('d/m/Y') }}</td>
                                <td class="lg-mono">{{ $reservation->check_in_date->diffInDays($reservation->check_out_date) }}</td>
                                <td class="lg-mono">{{ number_format((float) $reservation->total_amount, 2, ',', '.') }} Kz</td>
                                <td><span class="lg-pill lg-pill-emerald">{{ $reservation->status->label() }}</span></td>
                                <td class="text-end">
                                    @if (in_array($reservation->status->value, \App\Enums\ReservationStatus::activeValues(), true))
                                        <a
                                            href="{{ route('admin.consumptions.create', ['reservation_id' => $reservation->id]) }}"
                                            class="btn btn-sm btn-secondary"
                                        >Lançar serviço</a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">Ainda não existem reservas que correspondam à pesquisa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($reservations->hasPages())
                <div class="card-footer">{{ $reservations->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>
    </div>
@endsection
