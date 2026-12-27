@extends('layouts.main')

@section('title', 'Detalhes do funcionário')
@section('page_title', 'Detalhes do funcionário')
@section('body_class', 'employee-theme')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Dados do funcionário</h4>
        </div>
        <div class="card-body">
            <div class="d-flex guest-list mb-4 align-items-center">
                <img
                    src="{{ $employee->image ? asset('storage/' . $employee->image) : asset('assest/images/guest-img/pic-1.jpg') }}"
                    alt="Foto de {{ $employee->name }}"
                    width="100"
                    height="100"
                    class="rounded"
                    style="object-fit: cover;"
                >
                <div class="ms-3">
                    <h4 class="m-0">{{ $employee->name }}</h4>
                    <div class="lg-mono text-muted mb-1">{{ $employee->employee_code }}</div>
                    <span class="lg-pill {{ $employee->status === \App\Enums\EntityStatus::Active ? 'lg-pill-emerald' : 'lg-pill-crimson' }}">
                        {{ $employee->status->label() }}
                    </span>
                </div>
            </div>

            <dl class="row mb-4">
                <dt class="col-sm-3">Código</dt>
                <dd class="col-sm-9 lg-mono">{{ $employee->employee_code }}</dd>

                <dt class="col-sm-3">Cargo / Função</dt>
                <dd class="col-sm-9">{{ $employee->role_title ?: '—' }}</dd>

                <dt class="col-sm-3">Telefone</dt>
                <dd class="col-sm-9">{{ $employee->phone ?: '—' }}</dd>

                <dt class="col-sm-3">E-mail</dt>
                <dd class="col-sm-9">
                    @if ($employee->user)
                        {{ $employee->user->email }}
                    @else
                        Sem conta de acesso
                        @if (auth()->user()->hasPermission('users.manage'))
                            · <a href="{{ route('admin.users.create', ['employee_id' => $employee->id]) }}">Criar conta</a>
                        @endif
                    @endif
                </dd>

                <dt class="col-sm-3">Data de admissão</dt>
                <dd class="col-sm-9">{{ $employee->admission_date?->format('d/m/Y') ?? '—' }}</dd>

                <dt class="col-sm-3">Estado</dt>
                <dd class="col-sm-9">{{ $employee->status->label() }}</dd>
            </dl>

            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Voltar à lista</a>
            <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-primary">Editar funcionário</a>
        </div>
    </div>
</div>
@endsection
