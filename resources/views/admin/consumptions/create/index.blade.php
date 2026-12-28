@extends('layouts.main')

@section('title', 'Lançar consumo')
@section('page_title', 'Lançar consumo')

@section('content')
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($reservations->isEmpty())
            <div class="alert alert-info">
                Ainda não existem reservas activas para lançar consumos. Assim que o módulo de Reservas (Fase 3) tiver reservas registadas, poderá seleccioná-las aqui.
                <a href="{{ route('admin.services.index') }}" class="alert-link ms-2">Voltar a Serviços & Consumos</a>
            </div>
        @else
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Registar utilização de serviço</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted">Escolha a reserva do hóspede e o serviço utilizado. O preço fica registado e o total da conta é recalculado.</p>
                    <form action="{{ route('admin.consumptions.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="reservation_id" class="form-label">Hóspede / reserva</label>
                                <select id="reservation_id" name="reservation_id" class="form-control @error('reservation_id') is-invalid @enderror" required>
                                    <option value="">Seleccione a reserva</option>
                                    @foreach ($reservations as $reservation)
                                        <option value="{{ $reservation->id }}" @selected((string) old('reservation_id', $selectedReservationId) === (string) $reservation->id)>
                                            {{ $reservation->reservation_code }} — {{ $reservation->guest?->name }} ({{ $reservation->status->label() }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('reservation_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="service_id" class="form-label">Serviço</label>
                                <select id="service_id" name="service_id" class="form-control @error('service_id') is-invalid @enderror" required>
                                    <option value="">Seleccione o serviço</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}" data-price="{{ $service->unit_price }}" @selected((string) old('service_id') === (string) $service->id)>
                                            {{ $service->name }} — {{ number_format((float) $service->unit_price, 2, ',', '.') }} Kz
                                        </option>
                                    @endforeach
                                </select>
                                @error('service_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="reservation_room_id" class="form-label">Quarto (opcional, reservas de grupo)</label>
                                <select id="reservation_room_id" name="reservation_room_id" class="form-control @error('reservation_room_id') is-invalid @enderror">
                                    <option value="">Conta geral da reserva</option>
                                    @foreach ($reservations as $reservation)
                                        @foreach ($reservation->reservationRooms as $resRoom)
                                            <option
                                                value="{{ $resRoom->id }}"
                                                data-reservation="{{ $reservation->id }}"
                                                @selected((string) old('reservation_room_id') === (string) $resRoom->id)
                                            >
                                                {{ $reservation->reservation_code }} · Quarto {{ $resRoom->room?->room_number }}
                                            </option>
                                        @endforeach
                                    @endforeach
                                </select>
                                @error('reservation_room_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="quantity" class="form-label">Quantidade</label>
                                <input id="quantity" type="number" min="1" max="1000" name="quantity" value="{{ old('quantity', 1) }}" class="form-control lg-mono @error('quantity') is-invalid @enderror" required>
                                @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="consumed_at" class="form-label">Data / Hora</label>
                                <input id="consumed_at" type="datetime-local" name="consumed_at" value="{{ old('consumed_at', now()->format('Y-m-d\TH:i')) }}" class="form-control lg-mono @error('consumed_at') is-invalid @enderror">
                                @error('consumed_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12 mb-3">
                                <label for="notes" class="form-label">Observações (opcional)</label>
                                <textarea id="notes" name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <span class="text-muted">Total estimado (calculado oficialmente no servidor): </span>
                            <strong id="consumption-preview" class="lg-mono">0,00 Kz</strong>
                        </div>

                        <button type="submit" class="btn btn-primary">Registar utilização e lançar na conta</button>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const reservationSelect = document.getElementById('reservation_id');
        const roomSelect = document.getElementById('reservation_room_id');
        const serviceSelect = document.getElementById('service_id');
        const qtyInput = document.getElementById('quantity');
        const preview = document.getElementById('consumption-preview');

        if (!reservationSelect || !serviceSelect) {
            return;
        }

        // Mostra apenas os quartos pertencentes à reserva seleccionada.
        const syncRooms = () => {
            const resId = reservationSelect.value;
            Array.from(roomSelect.options).forEach((option) => {
                if (!option.dataset.reservation) {
                    return;
                }
                const matches = resId !== '' && option.dataset.reservation === resId;
                option.hidden = !matches;
                if (!matches && option.selected) {
                    roomSelect.value = '';
                }
            });
        };

        // Atualiza o valor estimado em Kz (o cálculo oficial ocorre no ConsumptionService).
        const updatePreview = () => {
            const selected = serviceSelect.options[serviceSelect.selectedIndex];
            const price = parseFloat(selected?.dataset?.price || '0');
            const qty = parseInt(qtyInput.value || '0', 10);
            const total = price * (isNaN(qty) ? 0 : qty);
            preview.textContent = total.toLocaleString('pt-PT', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' Kz';
        };

        reservationSelect.addEventListener('change', syncRooms);
        serviceSelect.addEventListener('change', updatePreview);
        qtyInput.addEventListener('input', updatePreview);

        syncRooms();
        updatePreview();
    });
</script>
@endpush
