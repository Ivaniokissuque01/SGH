<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de tipos de quarto</title>

    <style>
        body { font-family: Arial, sans-serif; }
        h2, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; }
        th { background: #eee; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <h2>SGH — Sistema de Gestão Hoteleira</h2>
    <p>Relatório de tipos de quarto</p>
    <p>Data: {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Capacidade</th>
                <th>Preço da diária</th>
            </tr>
        </thead>

        <tbody>
            @forelse($roomTypes as $roomType)
                <tr>
                    <td>{{ $roomType->id }}</td>
                    <td>{{ $roomType->name }}</td>
                    <td>{{ $roomType->description ?: '-' }}</td>
                    <td>{{ $roomType->capacity }}</td>
                    <td>{{ number_format($roomType->price_per_night, 2, ',', '.') }} Kz</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Nenhum registo encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>Total de registos: {{ $roomTypes->count() }}</p>

    <button class="no-print" onclick="window.print()">
        Imprimir ou guardar em PDF
    </button>
</body>
</html>