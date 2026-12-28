@extends('admin.reports.pdf.layout')

@section('title', 'Relatório de perfis de acesso')
@section('report_title', 'Relatório de perfis de acesso')

@section('content')
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Slug</th>
                <th>Descrição</th>
                <th>Permissões</th>
                <th>Utilizadores</th>
                <th>Data de registo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($profiles as $profile)
                <tr>
                    <td>{{ $profile->id }}</td>
                    <td>{{ $profile->name }}</td>
                    <td>{{ $profile->slug ?: '—' }}</td>
                    <td>{{ $profile->description ?: 'Sem descrição' }}</td>
                    <td>{{ $profile->permissions_count ?? $profile->permissions()->count() }}</td>
                    <td>{{ $profile->users_count ?? $profile->users()->count() }}</td>
                    <td>{{ $profile->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Nenhum perfil encontrado com os filtros seleccionados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary">
        <strong>Total de perfis:</strong> {{ $totalProfiles }} ·
        <strong>Com descrição:</strong> {{ $profilesWithDescription }}
    </p>
@endsection
