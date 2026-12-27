@extends('layouts.main')

@section('title', 'Registar consumo de serviÃ§o')
@section('page_title', 'Registar consumo de serviÃ§o')

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h2 class="card-title mb-0">Novo consumo de serviÃ§o</h2>
            </div>
            <div class="card-body">
                @include('admin.service-consumptions.form', [
                    'action' => route('admin.service-consumptions.store'),
                ])
            </div>
        </div>
    </div>
@endsection
