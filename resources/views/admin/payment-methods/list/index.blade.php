@extends('layouts.main')

@section('title', 'Métodos de pagamento')
@section('page_title', 'Gestão de métodos de pagamento')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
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

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="font-w500 mb-1">Métodos de pagamento</h2>
                <p class="mb-0">Consulte e gira os meios de pagamento aceites pelo hotel.</p>
            </div>
            <a href="{{ route('admin.payment-methods.create') }}" class="btn btn-primary mt-3 mt-md-0">
                Cadastrar método
            </a>
        </div>

        <form action="{{ route('admin.payment-methods.index') }}" method="GET" class="row g-3 align-items-end mb-4">
            <div class="col-md-6">
                <label for="payment-method-search" class="form-label">Pesquisar por nome</label>
                <input
                    id="payment-method-search"
                    type="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    class="form-control"
                    placeholder="Nome do método de pagamento"
                >
            </div>
            <div class="col-md-3">
                <label for="payment-method-active" class="form-label">Estado</label>
                <select id="payment-method-active" name="active" class="form-control">
                    <option value="">Todos os estados</option>
                    <option value="1" @selected((string) ($filters['active'] ?? '') === '1')>Activo</option>
                    <option value="0" @selected((string) ($filters['active'] ?? '') === '0')>Inactivo</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-secondary">Limpar</a>
            </div>
        </form>

        <form id="relatorio" action="{{ route('admin.payment-methods.report') }}" method="GET" class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">Relatório de métodos de pagamento</h4>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-sm-6 col-lg-3">
                        <label for="report-payment-method-name" class="form-label">Método de pagamento</label>
                        <input id="report-payment-method-name" name="name" class="form-control" placeholder="Todos os métodos">
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label for="report-payment-method-active" class="form-label">Estado</label>
                        <select id="report-payment-method-active" name="active" class="form-control">
                            <option value="">Todos os estados</option>
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label for="report-start-date" class="form-label">Registo desde</label>
                        <input id="report-start-date" type="date" name="start_date" class="form-control">
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label for="report-end-date" class="form-label">Registo até</label>
                        <input id="report-end-date" type="date" name="end_date" class="form-control">
                    </div>
                    <div class="col-lg-3">
                        <button type="submit" class="btn btn-primary">Gerar relatório</button>
                    </div>
                </div>
            </div>
        </form>

        @if ($paymentMethods->isEmpty())
            <div class="alert alert-info">
                Ainda não existem métodos de pagamento registados. Utilize “Cadastrar método” para adicionar o primeiro.
            </div>
        @else
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Estado</th>
                                <th>Data de registo</th>
                                <th>Acções</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($paymentMethods as $paymentMethod)
                                <tr>
                                    <td>{{ $paymentMethod->id }}</td>
                                    <td>{{ $paymentMethod->name }}</td>
                                    <td>
                                        <span class="badge {{ $paymentMethod->active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $paymentMethod->active ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td>{{ $paymentMethod->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            <a href="{{ route('admin.payment-methods.show', $paymentMethod) }}" class="btn btn-sm btn-info">Detalhes</a>
                                            <a href="{{ route('admin.payment-methods.edit', $paymentMethod) }}" class="btn btn-sm btn-primary">Editar</a>
                                            <form action="{{ route('admin.payment-methods.toggle-status', $paymentMethod) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-warning">
                                                    {{ $paymentMethod->active ? 'Desactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                            <form
                                                action="{{ route('admin.payment-methods.destroy', $paymentMethod) }}"
                                                method="POST"
                                                onsubmit="return confirm('Tem a certeza de que deseja eliminar este método de pagamento?');"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($paymentMethods->hasPages())
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                    <p class="mb-2 mb-md-0">
                        A mostrar {{ $paymentMethods->firstItem() }} a {{ $paymentMethods->lastItem() }} de {{ $paymentMethods->total() }} métodos de pagamento
                    </p>
                    {{ $paymentMethods->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection
