@extends('layouts.main')

@section('title', 'Hóspedes & Clientes')
@section('page_title', 'Gestão de hóspedes e clientes')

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
                <h2 class="font-w500 mb-1">Hóspedes & Clientes</h2>
                <p class="mb-0">Registo unificado de hóspedes particulares e clientes empresariais.</p>
            </div>
            <a href="{{ route('admin.guests.create') }}" class="btn btn-primary mt-3 mt-md-0">
                Cadastrar hóspede
            </a>
        </div>

        <form action="{{ route('admin.guests.index') }}" method="GET" class="row g-3 align-items-end mb-4">
            <div class="col-md-3">
                <label for="guest-search" class="form-label">Pesquisar</label>
                <input
                    id="guest-search"
                    type="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    class="form-control"
                    placeholder="Código, nome, NIF, documento ou e-mail"
                >
            </div>
            <div class="col-md-2">
                <label for="guest-type" class="form-label">Tipo</label>
                <select id="guest-type" name="type" class="form-control">
                    <option value="">Todos</option>
                    @foreach ($guestTypes as $guestType)
                        <option value="{{ $guestType->value }}" @selected(($filters['type'] ?? '') === $guestType->value)>
                            {{ $guestType->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="guest-document-type" class="form-label">Documento</label>
                <select id="guest-document-type" name="document_type" class="form-control">
                    <option value="">Todos os tipos</option>
                    @foreach ($documentTypes as $documentType)
                        <option value="{{ $documentType->value }}" @selected(($filters['document_type'] ?? '') === $documentType->value)>
                            {{ $documentType->label() }}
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
                <h4 class="card-title mb-0">Relatório PDF de hóspedes e clientes</h4>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-sm-6 col-lg-3">
                        <label for="report-guest-search" class="form-label">Nome, NIF ou documento</label>
                        <input id="report-guest-search" name="search" class="form-control" placeholder="Todos os registos">
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label for="report-guest-type" class="form-label">Tipo</label>
                        <select id="report-guest-type" name="type" class="form-control">
                            <option value="">Todos</option>
                            @foreach ($guestTypes as $guestType)
                                <option value="{{ $guestType->value }}">{{ $guestType->label() }}</option>
                            @endforeach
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
                        <button type="submit" class="btn btn-primary w-100">Gerar PDF</button>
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
                                <th>Código</th>
                                <th>Tipo</th>
                                <th>Nome / Empresa</th>
                                <th>Documento / NIF</th>
                                <th>Telefone</th>
                                <th>E-mail</th>
                                <th>Estado</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($guests as $guest)
                                <tr>
                                    <td class="lg-mono">{{ $guest->guest_code }}</td>
                                    <td><span class="lg-pill {{ $guest->type === \App\Enums\GuestType::Corporate ? 'lg-pill-gold' : 'lg-pill-slate' }}">{{ $guest->type->label() }}</span></td>
                                    <td>
                                        <div class="fw-semibold">{{ $guest->name }}</div>
                                        @if ($guest->company_name)
                                            <small class="text-muted">{{ $guest->company_name }}</small>
                                        @endif
                                    </td>
                                    <td class="lg-mono">
                                        @if ($guest->tax_id)
                                            NIF: {{ $guest->tax_id }}
                                        @elseif ($guest->document_number)
                                            {{ $guest->document_number }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $guest->phone }}</td>
                                    <td>{{ $guest->email ?: '—' }}</td>
                                    <td><span class="lg-pill {{ $guest->status === \App\Enums\EntityStatus::Active ? 'lg-pill-emerald' : 'lg-pill-crimson' }}">{{ $guest->status->label() }}</span></td>
                                    <td class="text-end">
                                        @include('admin.partials.row-actions', [
                                            'label' => $guest->name,
                                            'items' => [
                                                ['label' => 'Ver detalhes', 'url' => route('admin.guests.show', $guest)],
                                                ['label' => 'Editar hóspede', 'url' => route('admin.guests.edit', $guest)],
                                                [
                                                    'label' => 'Eliminar hóspede',
                                                    'url' => route('admin.guests.destroy', $guest),
                                                    'method' => 'DELETE',
                                                    'class' => 'text-danger',
                                                    'confirmation' => 'Tem a certeza de que deseja eliminar este registo?',
                                                ],
                                            ],
                                        ])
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
