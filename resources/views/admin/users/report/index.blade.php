@extends('admin.reports.pdf.layout')

@section('title', 'Relatório de Contas de Acesso')
@section('report_title', 'Relatório de Contas de Acesso')

@section('report_meta')
    @if (! empty($search))
        <p class="meta">Pesquisa aplicada: {{ $search }}</p>
    @endif
@endsection

@section('content')
    <table>
        <thead>
            <tr>
                <th>Utilizador</th>
                <th>E-mail</th>
                <th>Funcionário Associado</th>
                <th>Último Acesso</th>
                <th>Alteração de Senha</th>
                <th>Estado</th>
                <th>Data de Registo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->display_name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->employee?->employee_code ? $user->employee->employee_code.' · '.$user->employee->name : 'Sem associação' }}</td>
                    <td>{{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}</td>
                    <td>{{ $user->password_change_required ? 'Pendente' : 'Actualizada' }}</td>
                    <td>{{ $user->is_active ? 'Activo' : 'Inactivo' }}</td>
                    <td>{{ $user->created_at?->format('d/m/Y') ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Nenhuma conta de acesso encontrada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary">
        <strong>Total de contas:</strong> {{ $users->count() }} ·
        <strong>Activas:</strong> {{ $activeCount }} ·
        <strong>Inactivas:</strong> {{ $inactiveCount }}
    </p>
@endsection
