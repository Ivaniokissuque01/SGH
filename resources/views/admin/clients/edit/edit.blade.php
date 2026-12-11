@extends('layouts.main')

@section('title', 'Editar cliente')
@section('page_title', 'Editar cliente')
@section('body_class', 'client-theme')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Editar cliente</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.clients.update', $client) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.clients.form', ['client' => $client])
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Atualizar</button>
                    <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection