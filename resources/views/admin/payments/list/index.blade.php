@extends('layouts.main')

@section('title', 'Pagamentos & Facturas')
@section('page_title', 'Pagamentos & Facturas')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title mb-0">Registar Pagamento</h3>
        </div>
        <div class="card-body">
            @if ($reservations->isEmpty())
                <p class="mb-0 text-muted">
                    Para registar um pagamento, é necessário ter pelo menos uma reserva activa.
                </p>
            @else
                <form action="{{ route('admin.payments.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-lg-5">
                            <label for="reservation_id" class="form-label">Reserva</label>
                            <select id="reservation_id" name="reservation_id" class="form-select @error('reservation_id') is-invalid @enderror" required>
                                <option value="">Seleccione uma reserva</option>
                                @foreach ($reservations as $reservation)
                                    <option value="{{ $reservation->id }}" @selected((string) old('reservation_id') === (string) $reservation->id)>
                                        {{ $reservation->code }} · {{ $reservation->guest?->company_name ?: ($reservation->guest?->name ?? 'Hóspede') }} · Saldo: {{ number_format(max(0, (float) $reservation->total_amount - (float) ($reservation->paid_amount ?? 0)), 2, ',', '.') }} Kz
                                    </option>
                                @endforeach
                            </select>
                            @error('reservation_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-3">
                            <label for="payment_method" class="form-label">Método de pagamento</label>
                            <select id="payment_method" name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                <option value="">Seleccione um método</option>
                                @foreach ($paymentMethods as $paymentMethod)
                                    <option value="{{ $paymentMethod->value }}" @selected((string) old('payment_method') === $paymentMethod->value)>
                                        {{ $paymentMethod->label() }}{{ $paymentMethod->requiresReference() ? ' · referência obrigatória' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-2">
                            <label for="amount" class="form-label">Montante (Kz)</label>
                            <input id="amount" name="amount" type="number" min="0.01" step="0.01" value="{{ old('amount') }}" class="form-control lg-mono @error('amount') is-invalid @enderror" required>
                            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-2">
                            <label for="reference" class="form-label">Referência</label>
                            <input id="reference" name="reference" value="{{ old('reference') }}" class="form-control lg-mono @error('reference') is-invalid @enderror" maxlength="100">
                            @error('reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Registar pagamento</button>
                </form>
            @endif
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;letter-spacing:-0.02em;">Pagamentos &amp; Facturas</h2>
            <p class="mb-0" style="color:var(--lg-ink-secondary);">Movimentos financeiros registados na base de dados.</p>
        </div>
        <a
            href="{{ route('admin.payments.report', array_filter(['payment_method' => $filters['payment_method'] ?? null])) }}"
            class="btn btn-secondary"
        >
            Gerar relatório PDF
        </a>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3 class="card-title mb-0">Movimentos Financeiros</h3>
            <div class="lg-filter-bar">
                <a href="{{ route('admin.payments.index') }}" class="lg-filter-pill {{ empty($filters['payment_method']) ? 'is-active' : '' }}">Todos</a>
                @foreach ($paymentMethods as $paymentMethod)
                    <a
                        href="{{ route('admin.payments.index', ['payment_method' => $paymentMethod->value]) }}"
                        class="lg-filter-pill {{ ($filters['payment_method'] ?? '') === $paymentMethod->value ? 'is-active' : '' }}"
                    >
                        {{ $paymentMethod->label() }}
                    </a>
                @endforeach
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Factura</th>
                        <th>Referência</th>
                        <th>Hóspede</th>
                        <th>Método</th>
                        <th>Data</th>
                        <th>Estado</th>
                        <th class="text-end">Montante</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        @php
                            $pillClass = match ($payment->status) {
                                \App\Enums\PaymentStatus::Paid => 'lg-pill-emerald',
                                \App\Enums\PaymentStatus::Pending => 'lg-pill-amber',
                                default => 'lg-pill-crimson',
                            };
                        @endphp
                        <tr>
                            <td class="lg-mono fw-semibold">{{ $payment->invoice?->invoice_number ?? '—' }}</td>
                            <td class="lg-mono">{{ $payment->reference ?: $payment->receipt_code }}</td>
                            <td class="fw-semibold">{{ $payment->reservation?->guest?->company_name ?: ($payment->reservation?->guest?->name ?? '—') }}</td>
                            <td>{{ $payment->payment_method?->label() ?? '—' }}</td>
                            <td class="lg-mono">{{ $payment->paid_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td><span class="lg-pill {{ $pillClass }}">{{ $payment->status->label() }}</span></td>
                            <td class="text-end lg-mono fw-semibold">{{ number_format((float) $payment->amount, 2, ',', '.') }} Kz</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Ainda não existem pagamentos registados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($payments->hasPages())
            <div class="card-footer">{{ $payments->links() }}</div>
        @endif
    </div>
@endsection
