<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $hotelSettings['name'] }} — Sistema de Gestão Hoteleira">
    <title>@yield('title', $hotelSettings['name'].' — Gestão Hoteleira')</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('assest/images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assest/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assest/css/liquid-glass.css') }}" rel="stylesheet">
</head>
<body class="lg-body @yield('body_class')">
    <div class="lg-shell">
        <div id="lg-sidebar-backdrop" class="lg-sidebar-backdrop" aria-hidden="true"></div>

        @include('layouts.sidebar')

        <div class="lg-main-wrapper">
            @include('layouts.header')

            <main class="lg-main" id="main-content">
                @yield('content')
            </main>

            @include('layouts.footer')
        </div>
    </div>

    {{-- Global Backdrop Overlay --}}
    <div id="lg-overlay" class="lg-overlay" aria-hidden="true"></div>

    {{-- Quick Search Command Palette (Ctrl+K) --}}
    <div id="lg-cmd-dialog" class="lg-cmd-dialog" role="dialog" aria-modal="true" aria-labelledby="lg-cmd-label">
        <div class="lg-cmd-input-wrap">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
            <label id="lg-cmd-label" for="lg-cmd-input" class="visually-hidden">Pesquisa rápida</label>
            <input id="lg-cmd-input" type="text" class="lg-cmd-input" placeholder="Ir para página, quarto, hóspede ou operação...">
            <span class="lg-kbd">ESC</span>
        </div>
        <div id="lg-cmd-results" class="lg-cmd-results"></div>
        <div class="lg-cmd-footer">
            <span>Navegar com <span class="lg-kbd">↑</span> <span class="lg-kbd">↓</span> · Abrir com <span class="lg-kbd">Enter</span></span>
            <span class="lg-mono">{{ $hotelSettings['name'] }} · Luanda</span>
        </div>
    </div>

    {{-- Right-Hand Glass Slide-Over Drawer --}}
    <aside id="lg-drawer" class="lg-drawer" role="dialog" aria-modal="true" aria-labelledby="lg-drawer-title">
        <div class="lg-drawer-header">
            <div>
                <h4 id="lg-drawer-title" class="mb-0" style="font-size:1.05rem;font-weight:650;">Detalhes</h4>
                <small id="lg-drawer-subtitle" style="color:var(--lg-ink-muted);"></small>
            </div>
            <button type="button" class="lg-icon-btn" data-lg-close aria-label="Fechar painel lateral">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>
        <div id="lg-drawer-body" class="lg-drawer-body"></div>
    </aside>

    {{-- Toast Notification --}}
    <div id="lg-toast" class="lg-toast" role="status" aria-live="polite"></div>

    <script>
        window.lgCommandItems = [
            @if (auth()->user()->hasPermission('dashboard.view'))
                { title: 'Painel Principal', subtitle: 'Visão geral, KPIs e movimentos do dia', category: 'Visão Geral', url: @json(route('admin.dashboard')) },
            @endif
            @if (auth()->user()->hasPermission('rooms.manage'))
                { title: 'Mapa de Quartos', subtitle: 'Estado dos quartos por piso e disponibilidade', category: 'Operações', url: @json(route('admin.rooms.index')) },
            @endif
            @if (auth()->user()->hasPermission('room-types.manage'))
                { title: 'Tipos de Quarto', subtitle: 'Standard, Deluxe Vista Baía, Suites e tarifas', category: 'Operações', url: @json(route('admin.room-types.index')) },
            @endif
            @if (auth()->user()->hasPermission('reservations.manage'))
                { title: 'Reservas', subtitle: 'Lista de reservas, filtros e nova reserva', category: 'Operações', url: @json(route('admin.reservations.index')) },
            @endif
            @if (auth()->user()->hasPermission('stays.manage'))
                { title: 'Check-in / Check-out', subtitle: 'Chegadas, partidas e recepção do dia', category: 'Operações', url: @json(route('admin.checkin.index')) },
            @endif
            @if (auth()->user()->hasPermission('services.manage'))
                { title: 'Serviços & Consumos', subtitle: 'Restaurante, Spa, Transfer e consumos em quarto', category: 'Operações', url: @json(route('admin.services.index')) },
            @endif
            @if (auth()->user()->hasPermission('guests.manage'))
                { title: 'Hóspedes & Clientes', subtitle: 'Particulares, empresas, BI/Passaporte e NIF', category: 'Clientes', url: @json(route('admin.guests.index')) },
            @endif
            @if (auth()->user()->hasPermission('employees.manage'))
                { title: 'Funcionários', subtitle: 'Equipa de ' + @json($hotelSettings['name']), category: 'Equipa', url: @json(route('admin.employees.index')) },
            @endif
            @if (auth()->user()->hasPermission('payments.manage'))
                { title: 'Pagamentos & Facturas', subtitle: 'Multicaixa Express, TPA, Transferência e Dinheiro', category: 'Financeiro', url: @json(route('admin.payments.index')) },
                { title: 'Métodos de Pagamento', subtitle: 'Configuração de meios de pagamento aceites', category: 'Financeiro', url: @json(route('admin.payment-methods.index')) },
            @endif
            @if (auth()->user()->hasPermission('reports.view'))
                { title: 'Relatórios', subtitle: 'Centro de relatórios operacionais e financeiros', category: 'Financeiro', url: @json(route('admin.reports.index')) },
            @endif
            @if (auth()->user()->hasPermission('settings.manage'))
                { title: 'Definições', subtitle: 'Configuração da unidade ' + @json($hotelSettings['name']), category: 'Sistema', url: @json(route('admin.settings.index')) },
            @endif
            @if (auth()->user()->hasPermission('users.manage'))
                { title: 'Contas de Acesso', subtitle: 'Criar e gerir contas de utilizadores', category: 'Sistema', url: @json(route('admin.users.index')) },
            @endif
            @foreach ($commandPaletteRecords as $item)
                { title: @json($item['title']), subtitle: @json($item['subtitle']), category: @json($item['category']), url: @json($item['url']) },
            @endforeach
        ];
    </script>
    <script src="{{ asset('assest/vendor/global/global.min.js') }}"></script>
    <script src="{{ asset('assest/vendor/chart.js/Chart.bundle.min.js') }}"></script>
    <script src="{{ asset('assest/js/liquid-glass.js') }}"></script>
    @stack('scripts')
</body>
</html>
