@extends('admin.reports.pdf.layout')

@section('title', 'Relatório de hóspedes e clientes')
@section('report_title', 'Relatório de hóspedes e clientes')

@section('content')
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Tipo</th>
                <th>Nome / Empresa</th>
                <th>NIF / Documento</th>
                <th>Telefone</th>
                <th>E-mail</th>
                <th>Nacionalidade</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($guests as $guest)
                <tr>
                    <td>{{ $guest->guest_code }}</td>
                    <td>{{ $guest->type->label() }}</td>
                    <td>
                        {{ $guest->name }}
                        @if ($guest->company_name)
                            <br><small>{{ $guest->company_name }}</small>
                        @endif
                    </td>
                    <td>{{ $guest->tax_id ?: ($guest->document_number ? ($guest->document_type?->label().': '.$guest->document_number) : '—') }}</td>
                    <td>{{ $guest->phone }}</td>
                    <td>{{ $guest->email ?: '—' }}</td>
                    <td>{{ $guest->nationality ?: '—' }}</td>
                    <td>{{ $guest->status->label() }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Nenhum hóspede encontrado com os filtros seleccionados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary">
        <strong>Total de registos:</strong> {{ $totalGuests }} ·
        <strong>Nacionalidades distintas:</strong> {{ $nationalitiesCount }}
    </p>
@endsection
