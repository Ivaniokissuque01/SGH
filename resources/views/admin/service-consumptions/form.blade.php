@php
    $serviceConsumption = $serviceConsumption ?? null;
    $isEditing = $serviceConsumption !== null;
@endphp

<form action="{{ $action }}" method="POST">
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    @if ($reservations->isEmpty() || $services->isEmpty())
        <div class="alert alert-warning">
            Para registar um consumo, cadastre pelo menos uma reserva e um serviÃ§o na
            <a href="{{ route('admin.services.index') }}">pÃ¡gina de ServiÃ§os & Consumos</a>.
        </div>
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="reservation_id" class="form-label">Reserva</label>
            <select id="reservation_id" name="reservation_id" class="form-select @error('reservation_id') is-invalid @enderror" required>
                <option value="">Seleccione uma reserva</option>
                @foreach ($reservations as $reservation)
                    <option value="{{ $reservation->id }}" @selected((string) old('reservation_id', $serviceConsumption?->reservation_id) === (string) $reservation->id)>
                        {{ $reservation->code }} â€” {{ $reservation->guest->name }} (ID {{ $reservation->id }})
                    </option>
                @endforeach
            </select>
            @error('reservation_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="service_id" class="form-label">ServiÃ§o</label>
            <select id="service_id" name="service_id" class="form-select @error('service_id') is-invalid @enderror" required>
                <option value="">Seleccione um serviÃ§o</option>
                @foreach ($services as $service)
                    <option value="{{ $service->id }}" data-price="{{ $service->unit_price }}" @selected((string) old('service_id', $serviceConsumption?->service_id) === (string) $service->id)>
                        {{ $service->name }} â€” {{ number_format((float) $service->unit_price, 2, ',', '.') }} Kz (ID {{ $service->id }})
                    </option>
                @endforeach
            </select>
            @error('service_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label for="quantity" class="form-label">Quantidade</label>
            <input id="quantity" type="number" name="quantity" value="{{ old('quantity', $serviceConsumption?->quantity ?? 1) }}" class="form-control @error('quantity') is-invalid @enderror" min="1" max="1000000" step="1" required>
            @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label for="unit_price" class="form-label">PreÃ§o unitÃ¡rio aplicado (Kz)</label>
            <input id="unit_price" type="number" name="unit_price" value="{{ old('unit_price', $serviceConsumption?->unit_price) }}" class="form-control @error('unit_price') is-invalid @enderror" min="0" max="9999999999.99" step="0.01" required>
            @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">O valor fica guardado neste consumo, mesmo que o preÃ§o do serviÃ§o mude.</div>
        </div>

        <div class="col-md-4">
            <label for="consumed_at" class="form-label">Data e hora do consumo</label>
            <input id="consumed_at" type="datetime-local" name="consumed_at" value="{{ old('consumed_at', $serviceConsumption?->consumed_at?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) }}" class="form-control @error('consumed_at') is-invalid @enderror" required>
            @error('consumed_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary" @disabled($reservations->isEmpty() || $services->isEmpty())>
            {{ $isEditing ? 'Guardar alteraÃ§Ãµes' : 'Registar consumo' }}
        </button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const serviceSelect = document.getElementById('service_id');
            const unitPrice = document.getElementById('unit_price');
            const isEditing = {{ Js::from($isEditing) }};

            serviceSelect?.addEventListener('change', () => {
                const selectedOption = serviceSelect.selectedOptions[0];
                unitPrice.value = selectedOption?.dataset.price ?? '';
            });

            if (!isEditing && !unitPrice.value && serviceSelect?.value) {
                unitPrice.value = serviceSelect.selectedOptions[0]?.dataset.price ?? '';
            }
        });
    </script>
@endpush
