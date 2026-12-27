<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Relatório — SGH')</title>
    <style>
        @page {
            margin: 26px;
        }

        body {
            color: #2D3134;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.4;
        }

        .header {
            border-bottom: 2px solid #9A7B3C;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }

        h1 {
            margin: 0 0 3px;
            font-size: 16px;
            color: #111111;
        }

        .subtitle {
            margin: 0;
            font-size: 12px;
            font-weight: bold;
            color: #9A7B3C;
        }

        .meta {
            margin: 6px 0 0;
            font-size: 9px;
            color: #555C62;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #D9DDE1;
            padding: 6px 7px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #F3F4F6;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
        }

        .text-right {
            text-align: right;
        }

        .summary {
            margin-top: 12px;
            font-size: 9.5px;
            color: #2D3134;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SGH — Sistema de Gestão Hoteleira</h1>
        <p class="subtitle">@yield('report_title')</p>
        <p class="meta">Data de geração: {{ ($generatedAt ?? now())->format('d/m/Y H:i') }}</p>
        @yield('report_meta')
    </div>

    @yield('content')
</body>
</html>
