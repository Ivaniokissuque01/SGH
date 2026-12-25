@extends('layouts.main')

@section('title', 'Lista de funcionários')
@section('page_title', 'Lista de funcionários')
@section('body_class', 'employee-theme')

@section('content')
<div class="container-fluid">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row mb-4 align-items-center">

        <div class="col-md-7 col-lg-8">
            <form action="{{ route('admin.employees.index') }}"
                  method="GET" role="search">

                <label class="visually-hidden" for="employee-search">
                    Pesquisar funcionário
                </label>

                <div class="input-group">
                    <input type="search"
                           id="employee-search"
                           name="search"
                           value="{{ $search ?? '' }}"
                           class="form-control"
                           placeholder="Pesquisar pelo nome ou telefone">

                    <button class="btn btn-primary" type="submit">
                        Pesquisar
                    </button>
                </div>

            </form>
        </div>

        <div class="col-md-5 col-lg-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('admin.employees.create') }}"
               class="btn btn-primary">
                Cadastrar funcionário
            </a>
        </div>

    </div>

    {{-- Relatório --}}
    <form action="{{ route('admin.employees.report') }}"
          method="GET"
          class="row g-3 align-items-end mb-4">

        <input type="hidden" name="search" value="{{ $search ?? '' }}">

        <div class="col-sm-5 col-lg-3">
            <label for="report-start-date" class="form-label">
                Data inicial
            </label>

            <input type="date"
                   id="report-start-date"
                   name="start_date"
                   value="{{ old('start_date') }}"
                   class="form-control @error('start_date') is-invalid @enderror">

            @error('start_date')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="col-sm-5 col-lg-3">
            <label for="report-end-date" class="form-label">
                Data final
            </label>

            <input type="date"
                   id="report-end-date"
                   name="end_date"
                   value="{{ old('end_date') }}"
                   class="form-control @error('end_date') is-invalid @enderror">

            @error('end_date')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="col-sm-2">
            <button type="submit" class="btn btn-primary">
                Gerar relatório
            </button>
        </div>

    </form>

    {{-- Tabela --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fotografia</th>
                            <th>Nome completo</th>
                            <th>Telefone</th>
                            <th>Data de admissão</th>
                            <th>Estado</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($employees as $employee)
                            <tr>

                                <td>{{ $employee->id }}</td>

                                {{-- Fotografia --}}
                                <td>
                                    <img
                                        src="{{ $employee->image
                                            ? asset('storage/' . $employee->image)
                                            : asset('assest/images/guest-img/pic-1.jpg') }}"
                                        alt="Foto de {{ $employee->name }}"
                                        width="45"
                                        height="45"
                                        class="rounded-circle"
                                        style="object-fit: cover;"
                                    >
                                </td>

                                <td>{{ $employee->name }}</td>

                                <td>{{ $employee->phone ?: '—' }}</td>

                                <td>
                                    {{ $employee->admission_date
                                        ? \Carbon\Carbon::parse($employee->admission_date)->format('d/m/Y')
                                        : '—' }}
                                </td>

                                <td>
                                    <span class="badge {{ $employee->status === 'active'
                                        ? 'badge-success'
                                        : 'badge-danger' }}">

                                        {{ $employee->status === 'active'
                                            ? 'Ativo'
                                            : 'Inativo' }}
                                    </span>
                                </td>

                                {{-- Ações --}}
                                <td class="text-end">
                                    <div class="dropdown">

                                        <button
                                            class="btn btn-primary light sharp"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                            aria-label="Ações para {{ $employee->name }}"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 width="18"
                                                 height="18"
                                                 viewBox="0 0 24 24"
                                                 aria-hidden="true">

                                                <circle cx="5" cy="12" r="2" fill="currentColor"/>
                                                <circle cx="12" cy="12" r="2" fill="currentColor"/>
                                                <circle cx="19" cy="12" r="2" fill="currentColor"/>

                                            </svg>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">

                                            <li>
                                                <a class="dropdown-item"
                                                   href="{{ route('admin.employees.show', $employee) }}">
                                                    Ver detalhes
                                                </a>
                                            </li>

                                            <li>
                                                <a class="dropdown-item"
                                                   href="{{ route('admin.employees.edit', $employee) }}">
                                                    Editar funcionário
                                                </a>
                                            </li>

                                            <li>
                                                <form
                                                    action="{{ route('admin.employees.toggle-status', $employee) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Deseja alterar o estado deste funcionário?');"
                                                >

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="dropdown-item {{ $employee->status === 'active'
                                                            ? 'text-danger'
                                                            : 'text-success' }}">

                                                        {{ $employee->status === 'active'
                                                            ? 'Desativar funcionário'
                                                            : 'Ativar funcionário' }}

                                                    </button>

                                                </form>
                                            </li>

                                        </ul>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    Nenhum funcionário encontrado.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>
        </div>

        @if ($employees->hasPages())
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">

                <p class="mb-2 mb-md-0">
                    A mostrar {{ $employees->firstItem() }}
                    a {{ $employees->lastItem() }}
                    de {{ $employees->total() }} funcionários
                </p>

                {{ $employees->links('pagination::bootstrap-5') }}

            </div>
        @endif

    </div>

</div>
@endsection