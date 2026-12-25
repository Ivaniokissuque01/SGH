<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">

    <title>Relatório de funcionários</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        h2, h3 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #cccccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #eeeeee;
        }

        .info {
            margin-bottom: 15px;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
        }
    </style>
</head>

<body>

    <h2>SGH</h2>
    <h3>Sistema de Gestão Hoteleira</h3>
    <h3>Relatório de funcionários</h3>

    <div class="info">
        <strong>Data de emissão:</strong>
        {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Nome completo</th>
                <th>Telefone</th>
                <th>Data de admissão</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($employees as $employee)

                <tr>
                    <td>{{ $employee->id }}</td>

                    <td>{{ $employee->name }}</td>

                    <td>{{ $employee->phone ?: '—' }}</td>

                    <td>
                        {{ $employee->admission_date
                            ? \Carbon\Carbon::parse($employee->admission_date)->format('d/m/Y')
                            : '—' }}
                    </td>

                    <td>
                        {{ $employee->status === 'active'
                            ? 'Ativo'
                            : 'Inativo' }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5">
                        Nenhum funcionário encontrado.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">
        <strong>Total de funcionários:</strong>
        {{ count($employees) }}
    </div>

</body>
</html>