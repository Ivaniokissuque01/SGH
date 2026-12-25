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

            <div class="d-flex guest-list mb-4">

                <img
                    src="{{ $employee->image
                        ? asset('storage/' . $employee->image)
                        : asset('assest/images/guest-img/pic-1.jpg') }}"
                    alt="Foto de {{ $employee->name }}"
                    width="100"
                    height="100"
                    class="rounded"
                    style="object-fit: cover;"
                >

                <div class="ms-3">

                    <h4 class="m-0">{{ $employee->name }}</h4>

                    <span class="badge {{ $employee->status === 'active'
                        ? 'badge-success'
                        : 'badge-danger' }}">

                        {{ $employee->status === 'active'
                            ? 'Ativo'
                            : 'Inativo' }}
                    </span>

                </div>
            </div>

            <dl class="row mb-4">

                <dt class="col-sm-3">ID</dt>
                <dd class="col-sm-9">
                    {{ $employee->id }}
                </dd>

                <dt class="col-sm-3">Nome completo</dt>
                <dd class="col-sm-9">
                    {{ $employee->name }}
                </dd>

                <dt class="col-sm-3">Telefone</dt>
                <dd class="col-sm-9">
                    {{ $employee->phone ?: '—' }}
                </dd>

                <dt class="col-sm-3">Data de admissão</dt>
                <dd class="col-sm-9">
                    {{ $employee->admission_date
                        ? \Carbon\Carbon::parse($employee->admission_date)->format('d/m/Y')
                        : '—' }}
                </dd>

                <dt class="col-sm-3">Estado</dt>
                <dd class="col-sm-9">
                    {{ $employee->status === 'active'
                        ? 'Ativo'
                        : 'Inativo' }}
                </dd>

            </dl>

            <a href="{{ route('admin.employees.index') }}"
               class="btn btn-secondary">
                Voltar à lista
            </a>

            <a href="{{ route('admin.employees.edit', $employee) }}"
               class="btn btn-primary">
                Editar funcionário
            </a>

        </div>
    </div>
</div>
@endsection