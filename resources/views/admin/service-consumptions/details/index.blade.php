@extends('layouts.main')

@section('title', 'Detalhes do consumo')
@section('page_title', 'Detalhes do consumo de serviÃ§o')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="card-title mb-1">Consumo #{{ $serviceConsumption->id }}</h2>
                    <span>Registado em {{ $serviceConsumption->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <span class="lg-mono fw-bold">
                    {{ number_format($serviceConsumption->quantity * (float) $serviceConsumption->unit_price, 2, ',', '.') }} Kz
                </span>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Reserva</dt>
                    <dd class="col-sm-8">{{ $serviceConsumption->reservation->code }} (ID {{ $serviceConsumption->reservation_id }})</dd>

                    <dt class="col-sm-4">HÃ³spede</dt>
                    <dd class="col-sm-8">{{ $serviceConsumption->reservation->guest->name }}</dd>

                    <dt class="col-sm-4">ServiÃ§o</dt>
                    <dd class="col-sm-8">{{ $serviceConsumption->service->name }} (ID {{ $serviceConsumption->service_id }})</dd>

                    <dt class="col-sm-4">Quantidade</dt>
                    <dd class="col-sm-8">{{ $serviceConsumption->quantity }}</dd>

                    <dt class="col-sm-4">PreÃ§o unitÃ¡rio aplicado</dt>
                    <dd class="col-sm-8">{{ number_format((float) $serviceConsumption->unit_price, 2, ',', '.') }} Kz</dd>

                    <dt class="col-sm-4">Data e hora do consumo</dt>
                    <dd class="col-sm-8">{{ $serviceConsumption->consumed_at->format('d/m/Y H:i') }}</dd>
                </dl>
                <a href="{{ route('admin.service-consumptions.edit', $serviceConsumption) }}" class="btn btn-primary">Editar consumo</a>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Voltar Ã  lista</a>
            </div>
        </div>
    </div>
@endsection
