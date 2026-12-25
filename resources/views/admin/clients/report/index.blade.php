<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de clientes</title>
    <style>
        @page {
            margin: 28px;
        }

        body {
            color: #2D3134;
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        h1 {
            margin-bottom: 4px;
            font-size: 18px;
        }

        p {
            margin: 0 0 18px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #D9DDE1;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #F3F4F6;
        }
    </style>
</head>
<body>
    <h1>SGH – Sistema de Gestão Hoteleira</h1>
    <p>Relatório de clientes registados</p>
    <p>Data de geração: {{ now()->format('d/m/Y H:i') }}</p>

    @if ($startDate || $endDate)
        <p>
            Período:
            {{ $startDate ? \Illuminate\Support\Carbon::parse($startDate)->format('d/m/Y') : 'Sem data inicial' }}
            a
            {{ $endDate ? \Illuminate\Support\Carbon::parse($endDate)->format('d/m/Y') : 'Sem data final' }}
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Código do cliente</th>
                <th>Nome completo</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Data de registo</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($clients as $client)
                <tr>
                    <td>{{ $client->client_code }}</td>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->phone ?: '—' }}</td>
                    <td>{{ $client->created_at->format('d/m/Y') }}</td>
                    <td>{{ $client->status === 'active' ? 'Ativo' : 'Inativo' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Nenhum cliente encontrado para o período seleccionado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
