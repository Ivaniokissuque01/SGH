@extends('layouts.main')

@section('title', 'Hóspedes')
@section('page_title', 'Gestão de hóspedes')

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
                <h2 class="font-w500 mb-1">Hóspedes</h2>
                <p class="mb-0">Consulte e gira o registo de hóspedes do hotel.</p>
            </div>
            <a href="{{ route('admin.guests.create') }}" class="btn btn-primary mt-3 mt-md-0">
                Cadastrar hóspede
            </a>
        </div>

        <form action="{{ route('admin.guests.index') }}" method="GET" class="row g-3 align-items-end mb-4">
            <div class="col-md-4">
                <label for="guest-search" class="form-label">Pesquisar</label>
                <input
                    id="guest-search"
                    type="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    class="form-control"
                    placeholder="Nome, documento, e-mail ou telefone"
                >
            </div>
            <div class="col-md-3">
                <label for="guest-document-type" class="form-label">Tipo de documento</label>
                <select id="guest-document-type" name="document_type" class="form-control">
                    <option value="">Todos os tipos</option>
                    @foreach ($documentTypes as $documentType)
                        <option value="{{ $documentType }}" @selected(($filters['document_type'] ?? '') === $documentType)>
                            {{ $documentType }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="guest-nationality" class="form-label">Nacionalidade</label>
                <select id="guest-nationality" name="nationality" class="form-control">
                    <option value="">Todas</option>
                    @foreach ($nationalities as $nationality)
                        <option value="{{ $nationality }}" @selected(($filters['nationality'] ?? '') === $nationality)>
                            {{ $nationality }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">Limpar</a>
            </div>
        </form>

        <form id="relatorio" action="{{ route('admin.guests.report') }}" method="GET" class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">Relatório de hóspedes</h4>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-sm-6 col-lg-3">
                        <label for="report-guest-search" class="form-label">Nome ou documento</label>
                        <input id="report-guest-search" name="search" class="form-control" placeholder="Todos os hóspedes">
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label for="report-guest-document-type" class="form-label">Tipo de documento</label>
                        <select id="report-guest-document-type" name="document_type" class="form-control">
                            <option value="">Todos os tipos</option>
                            @foreach ($documentTypes as $documentType)
                                <option value="{{ $documentType }}">{{ $documentType }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label for="report-guest-nationality" class="form-label">Nacionalidade</label>
                        <input id="report-guest-nationality" name="nationality" class="form-control" placeholder="Todas">
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label for="report-start-date" class="form-label">Registo desde</label>
                        <input id="report-start-date" type="date" name="start_date" class="form-control">
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label for="report-end-date" class="form-label">Registo até</label>
                        <input id="report-end-date" type="date" name="end_date" class="form-control">
                    </div>
                    <div class="col-lg-1">
                        <button type="submit" class="btn btn-primary w-100">Gerar</button>
                    </div>
                </div>
            </div>
        </form>

        @if ($guests->isEmpty())
            <div class="alert alert-info">
                Ainda não existem hóspedes registados. Utilize “Cadastrar hóspede” para adicionar o primeiro.
            </div>
        @else
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Tipo de documento</th>
                                <th>Documento</th>
                                <th>Telefone</th>
                                <th>E-mail</th>
                                <th>Data de nascimento</th>
                                <th>Nacionalidade</th>
                                <th>Acções</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($guests as $guest)
                                <tr>
                                    <td>{{ $guest->id }}</td>
                                    <td>{{ $guest->name }}</td>
                                    <td>{{ $guest->document_type }}</td>
                                    <td>{{ $guest->document_number }}</td>
                                    <td>{{ $guest->phone }}</td>
                                    <td>{{ $guest->email }}</td>
                                    <td>{{ $guest->birth_date->format('d/m/Y') }}</td>
                                    <td>{{ $guest->nationality }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            <a href="{{ route('admin.guests.show', $guest) }}" class="btn btn-sm btn-info">Detalhes</a>
                                            <a href="{{ route('admin.guests.edit', $guest) }}" class="btn btn-sm btn-primary">Editar</a>
                                            <form
                                                action="{{ route('admin.guests.destroy', $guest) }}"
                                                method="POST"
                                                onsubmit="return confirm('Tem a certeza de que deseja eliminar este hóspede?');"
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

            @if ($guests->hasPages())
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                    <p class="mb-2 mb-md-0">
                        A mostrar {{ $guests->firstItem() }} a {{ $guests->lastItem() }} de {{ $guests->total() }} hóspedes
                    </p>
                    {{ $guests->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection
