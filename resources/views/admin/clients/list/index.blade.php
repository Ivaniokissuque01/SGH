@extends('layouts.main')

@section('title', 'Lista de clientes')
@section('page_title', 'Lista de clientes')
@section('body_class', 'client-theme')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row mb-4 align-items-center">
            <div class="col-md-7 col-lg-8">
                <form action="{{ route('admin.clients.index') }}" method="GET" role="search">
                    <label class="visually-hidden" for="client-search">Pesquisar pelo código do cliente</label>
                    <div class="input-group">
                        <input
                            id="client-search"
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            class="form-control"
                            placeholder="Pesquisar pelo código do cliente"
                        >
                        <button class="btn btn-primary" type="submit">Pesquisar</button>
                    </div>
                </form>
            </div>
            <div class="col-md-5 col-lg-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">Cadastrar cliente</a>
            </div>
        </div>

        <form action="{{ route('admin.clients.report') }}" method="GET" class="row g-3 align-items-end mb-4">
            <div class="col-sm-5 col-lg-3">
                <label for="report-start-date" class="form-label">Data inicial</label>
                <input
                    id="report-start-date"
                    type="date"
                    name="start_date"
                    value="{{ old('start_date') }}"
                    class="form-control @error('start_date') is-invalid @enderror"
                >
                @error('start_date')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-sm-5 col-lg-3">
                <label for="report-end-date" class="form-label">Data final</label>
                <input
                    id="report-end-date"
                    type="date"
                    name="end_date"
                    value="{{ old('end_date') }}"
                    class="form-control @error('end_date') is-invalid @enderror"
                >
                @error('end_date')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-sm-2">
                <button type="submit" class="btn btn-primary">Gerar relatório</button>
            </div>
        </form>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Nome completo</th>
                                <th scope="col">E-mail</th>
                                <th scope="col">Telefone</th>
                                <th scope="col">Data de registo</th>
                                <th scope="col">Estado</th>
                                <th scope="col" class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($clients as $client)
                                <tr>
                                    <td>{{ $client->client_code }}</td>
                                    <td>{{ $client->name }}</td>
                                    <td>{{ $client->email }}</td>
                                    <td>{{ $client->phone ?: '—' }}</td>
                                    <td>{{ $client->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge {{ $client->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                                            {{ $client->status === 'active' ? 'Ativo' : 'Inativo' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="dropdown">
                                            <button
                                                class="btn btn-primary light sharp"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                                aria-label="Acções para {{ $client->name }}"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                                                    <circle cx="5" cy="12" r="2" fill="currentColor"/>
                                                    <circle cx="12" cy="12" r="2" fill="currentColor"/>
                                                    <circle cx="19" cy="12" r="2" fill="currentColor"/>
                                                </svg>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('admin.clients.show', $client) }}">Ver detalhes</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('admin.clients.edit', $client) }}">Editar cliente</a>
                                                </li>
                                                <li>
                                                    <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" onsubmit="return confirm('Tem a certeza de que deseja eliminar este cliente?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">Eliminar cliente</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">Nenhum cliente encontrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($clients->hasPages())
                <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
                    <p class="mb-2 mb-md-0">
                        A mostrar {{ $clients->firstItem() }} a {{ $clients->lastItem() }} de {{ $clients->total() }} clientes
                    </p>
                    {{ $clients->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
