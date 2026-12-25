@extends('layouts.main')

@section('title', 'Listar tipos de quarto')
@section('page_title', 'Tipos de quarto')

@section('content')
<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title">Lista de tipos de quarto</h4>

            <a href="{{ route('admin.room-types.create') }}"
               class="btn btn-primary">
                Cadastrar tipo
            </a>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('admin.room-types.index') }}"
                  class="row mb-4">
                <div class="col-md-8">
                    <input type="text" name="search"
                           class="form-control"
                           maxlength="255"
                           placeholder="Pesquisar por nome"
                           value="{{ $search }}">
                </div>

                <div class="col-md-4">
                    <button class="btn btn-primary" type="submit">
                        Pesquisar
                    </button>

                    <a href="{{ route('admin.room-types.report', ['search' => $search]) }}"
                       class="btn btn-secondary">
                        Relatório
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Capacidade</th>
                            <th>Preço da diária</th>
                            <th>Acções</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($roomTypes as $roomType)
                            <tr>
                                <td>{{ $roomType->id }}</td>
                                <td>{{ $roomType->name }}</td>
                                <td>{{ $roomType->capacity }}</td>
                                <td>
                                    {{ number_format($roomType->price_per_night, 2, ',', '.') }} Kz
                                </td>
                                <td>
                                    <a href="{{ route('admin.room-types.show', $roomType) }}"
                                       class="btn btn-info btn-sm">
                                        Detalhes
                                    </a>

                                    <a href="{{ route('admin.room-types.edit', $roomType) }}"
                                       class="btn btn-warning btn-sm">
                                        Editar
                                    </a>

                                    <form action="{{ route('admin.room-types.destroy', $roomType) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Deseja eliminar este tipo de quarto?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    Nenhum tipo de quarto cadastrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $roomTypes->links() }}
        </div>
    </div>
</div>
@endsection