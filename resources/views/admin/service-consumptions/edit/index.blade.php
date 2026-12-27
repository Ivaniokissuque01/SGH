@extends('layouts.main')

@section('title', 'Editar consumo de serviÃ§o')
@section('page_title', 'Editar consumo de serviÃ§o')

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h2 class="card-title mb-0">Editar consumo #{{ $serviceConsumption->id }}</h2>
            </div>
            <div class="card-body">
                @include('admin.service-consumptions.form', [
                    'action' => route('admin.service-consumptions.update', $serviceConsumption),
                    'serviceConsumption' => $serviceConsumption,
                ])
            </div>
        </div>
    </div>
@endsection
