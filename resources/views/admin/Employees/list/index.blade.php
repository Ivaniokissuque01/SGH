@extends('layouts.main')

@section('title', 'Lista de funcionários')
@section('page_title', 'Lista de funcionários')
@section('body_class', 'employee-theme')

@section('content')
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row mb-4 align-items-center">
        <div class="col-md-7 col-lg-8">
            <form action="{{ route('admin.employees.index') }}" method="GET" role="search">
                <label class="visually-hidden" for="employee-search">Pesquisar funcionário</label>
                <div class="input-group">
                    <input type="search" id="employee-search" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Pesquisar por código, nome, cargo, e-mail da conta ou telefone">
                    <button class="btn btn-primary" type="submit">Pesquisar</button>
                </div>
            </form>
        </div>
        <div class="col-md-5 col-lg-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">Cadastrar funcionário</a>
        </div>
    </div>

    <form action="{{ route('admin.employees.report') }}" method="GET" class="row g-3 align-items-end mb-4">
        <input type="hidden" name="search" value="{{ $search ?? '' }}">
        <div class="col-sm-5 col-lg-3">
            <label for="report-start-date" class="form-label">Data inicial</label>
            <input type="date" id="report-start-date" name="start_date" value="{{ old('start_date') }}" class="form-control @error('start_date') is-invalid @enderror">
            @error('start_date')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <div class="col-sm-5 col-lg-3">
            <label for="report-end-date" class="form-label">Data final</label>
            <input type="date" id="report-end-date" name="end_date" value="{{ old('end_date') }}" class="form-control @error('end_date') is-invalid @enderror">
            @error('end_date')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <div class="col-sm-2">
            <button type="submit" class="btn btn-primary">Gerar PDF</button>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Fotografia</th>
                            <th>Nome completo</th>
                            <th>Cargo</th>
                            <th>Telefone</th>
                            <th>Admissão</th>
                            <th>Estado</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employees as $employee)
                            <tr>
                                <td class="lg-mono">{{ $employee->employee_code }}</td>
                                <td>
                                    <img
                                        src="{{ $employee->image ? asset('storage/' . $employee->image) : asset('assest/images/guest-img/pic-1.jpg') }}"
                                        alt="Foto de {{ $employee->name }}"
                                        width="45"
                                        height="45"
                                        class="rounded-circle"
                                        style="object-fit: cover;"
                                    >
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $employee->name }}</div>
                                    @if ($employee->user)
                                        <small class="text-muted">{{ $employee->user->email }}</small>
                                    @elseif (auth()->user()->hasPermission('users.manage'))
                                        <a class="small" href="{{ route('admin.users.create', ['employee_id' => $employee->id]) }}">Criar conta de acesso</a>
                                    @endif
                                </td>
                                <td>{{ $employee->role_title ?: '—' }}</td>
                                <td>{{ $employee->phone ?: '—' }}</td>
                                <td>{{ $employee->admission_date?->format('d/m/Y') ?? '—' }}</td>
                                <td>
                                    <span class="lg-pill {{ $employee->status === \App\Enums\EntityStatus::Active ? 'lg-pill-emerald' : 'lg-pill-crimson' }}">
                                        {{ $employee->status->label() }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-primary light sharp" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Ações para {{ $employee->name }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                                                <circle cx="5" cy="12" r="2" fill="currentColor"/>
                                                <circle cx="12" cy="12" r="2" fill="currentColor"/>
                                                <circle cx="19" cy="12" r="2" fill="currentColor"/>
                                            </svg>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="{{ route('admin.employees.show', $employee) }}">Ver detalhes</a></li>
                                            <li><a class="dropdown-item" href="{{ route('admin.employees.edit', $employee) }}">Editar funcionário</a></li>
                                            <li>
                                                <form action="{{ route('admin.employees.toggle-status', $employee) }}" method="POST" onsubmit="return confirm('Deseja alterar o estado deste funcionário?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="dropdown-item {{ $employee->status === \App\Enums\EntityStatus::Active ? 'text-danger' : 'text-success' }}">
                                                        {{ $employee->status === \App\Enums\EntityStatus::Active ? 'Desativar funcionário' : 'Ativar funcionário' }}
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">Nenhum funcionário encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($employees->hasPages())
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
                <p class="mb-2 mb-md-0">
                    A mostrar {{ $employees->firstItem() }} a {{ $employees->lastItem() }} de {{ $employees->total() }} funcionários
                </p>
                {{ $employees->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
