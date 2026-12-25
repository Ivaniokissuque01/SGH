@extends('layouts.main')

@section('title', 'Editar funcionário')
@section('page_title', 'Editar funcionário')
@section('body_class', 'employee-theme')

@section('content')
<div class="container-fluid">
    <div class="card">

        <div class="card-header">
            <h4 class="card-title">Editar funcionário</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.employees.update', $employee) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Nome --}}
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">
                            Nome completo
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $employee->name) }}"
                               class="form-control @error('name') is-invalid @enderror"
                               required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Telefone --}}
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">
                            Telefone
                        </label>

                        <input type="text"
                               id="phone"
                               name="phone"
                               value="{{ old('phone', $employee->phone) }}"
                               class="form-control @error('phone') is-invalid @enderror"
                               required>

                        @error('phone')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Data de admissão --}}
                    <div class="col-md-6 mb-3">
                        <label for="admission_date" class="form-label">
                            Data de admissão
                        </label>

                        <input type="date"
                               id="admission_date"
                               name="admission_date"
                               value="{{ old('admission_date', $employee->admission_date
                                   ? \Carbon\Carbon::parse($employee->admission_date)->format('Y-m-d')
                                   : '') }}"
                               class="form-control @error('admission_date') is-invalid @enderror"
                               required>

                        @error('admission_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Estado --}}
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">
                            Estado
                        </label>

                        <select id="status"
                                name="status"
                                class="form-control @error('status') is-invalid @enderror"
                                required>

                            <option value="active"
                                @selected(old('status', $employee->status) === 'active')>
                                Ativo
                            </option>

                            <option value="inactive"
                                @selected(old('status', $employee->status) === 'inactive')>
                                Inativo
                            </option>

                        </select>

                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Alterar fotografia --}}
                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label">
                            Alterar fotografia
                        </label>

                        <input type="file"
                               id="image"
                               name="image"
                               accept="image/jpeg,image/png,image/webp"
                               class="form-control @error('image') is-invalid @enderror">

                        @error('image')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="mt-3">
                            <p>Fotografia atual:</p>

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
                        </div>

                    </div>

                </div>

                <div class="mt-3">

                    <button type="submit" class="btn btn-primary">
                        Atualizar
                    </button>

                    <a href="{{ route('admin.employees.index') }}"
                       class="btn btn-secondary">
                        Cancelar
                    </a>

                </div>

            </form>

        </div>
    </div>
</div>
@endsection