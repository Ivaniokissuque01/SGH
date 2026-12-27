@extends('layouts.main')

@section('title', 'Criar conta de acesso')
@section('page_title', 'Criar conta de acesso')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title h5">Nova conta</h2>
        </div>
        <div class="card-body">
            <p class="text-muted">A conta é opcional. Será gerada uma senha temporária, mostrada uma única vez após guardar, e o utilizador terá de a alterar no primeiro acesso.</p>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="employee_id" class="form-label">Associar funcionário (opcional)</label>
                        <select id="employee_id" name="employee_id" class="form-control @error('employee_id') is-invalid @enderror">
                            <option value="">Conta sem funcionário associado</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected((string) old('employee_id', $selectedEmployeeId) === (string) $employee->id)>
                                    {{ $employee->employee_code }} · {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Nome da conta (se não associar funcionário)</label>
                        <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">E-mail de acesso</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autocomplete="off" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Criar conta</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
