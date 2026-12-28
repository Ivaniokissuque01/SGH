@extends('layouts.main')

@section('title', 'Contas de acesso')
@section('page_title', 'Contas de acesso')

@section('content')
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if (session('temporary_password'))
        <div class="alert alert-warning" role="alert">
            <strong>Senha temporária — copie e entregue ao utilizador agora:</strong>
            <code class="d-block mt-2">{{ session('temporary_password') }}</code>
            <small>A senha deixa de ser válida depois da primeira alteração.</small>
        </div>
    @endif

    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <form action="{{ route('admin.users.index') }}" method="GET" role="search">
                <label class="visually-hidden" for="user-search">Pesquisar conta</label>
                <div class="input-group">
                    <input id="user-search" name="search" value="{{ $search }}" class="form-control" placeholder="Pesquisar por nome, e-mail ou funcionário">
                    <button class="btn btn-primary" type="submit">Pesquisar</button>
                </div>
            </form>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex justify-content-md-end flex-wrap gap-2">
            <a href="{{ route('admin.users.report', array_filter(['search' => $search])) }}" class="btn btn-secondary">Gerar relatório PDF</a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Criar conta de acesso</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Utilizador</th>
                            <th>Funcionário associado</th>
                            <th>Estado</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $user->display_name }}</div>
                                    <small class="text-muted">{{ $user->email }}</small>
                                    @if ($user->password_change_required)
                                        <span class="badge text-bg-warning">Alteração de senha pendente</span>
                                    @endif
                                </td>
                                <td>{{ $user->employee?->employee_code ? $user->employee->employee_code.' · '.$user->employee->name : 'Sem funcionário associado' }}</td>
                                <td>
                                    <span class="lg-pill {{ $user->is_active ? 'lg-pill-emerald' : 'lg-pill-crimson' }}">
                                        {{ $user->is_active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                    @if (! auth()->user()->is($user))
                                        <form action="{{ route('admin.users.reset-password', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Gerar uma nova senha temporária?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">Repor senha</button>
                                        </form>
                                        <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Alterar o estado desta conta?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                                {{ $user->is_active ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4">Nenhuma conta de acesso encontrada.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($users->hasPages())
            <div class="card-footer">{{ $users->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</div>
@endsection
