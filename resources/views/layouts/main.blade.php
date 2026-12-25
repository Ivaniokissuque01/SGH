<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Hotel Miradouro — Sistema de Gestão Hoteleira (Luanda, Angola)">
    <title>@yield('title', 'Hotel Miradouro — Gestão Hoteleira')</title>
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
            <span class="lg-mono">Hotel Miradouro · Luanda</span>
        </div>
    </div>

    {{-- Frosted Glass "+ Nova Reserva" Modal --}}
    <div id="lg-reservation-modal" class="lg-modal" role="dialog" aria-modal="true" aria-labelledby="lg-reservation-modal-title">
        <div class="lg-modal-header">
            <div>
                <h4 id="lg-reservation-modal-title" class="mb-0" style="font-size:1.05rem;font-weight:650;">Nova Reserva</h4>
                <small style="color:var(--lg-ink-muted);">Cálculo automático em Kwanzas (Kz) · Hotel Miradouro</small>
            </div>
            <button type="button" class="lg-icon-btn" data-lg-close aria-label="Fechar janela">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>
        <form id="lg-reservation-form">
            <div class="lg-modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="lg-res-guest" class="form-label">Nome do Hóspede</label>
                        <input id="lg-res-guest" type="text" class="form-control" placeholder="Ex.: Manuel Domingos Kiluanje" required>
                    </div>
                    <div class="col-md-6">
                        <label for="lg-res-doc" class="form-label">Documento (BI / Passaporte)</label>
                        <input id="lg-res-doc" type="text" class="form-control lg-mono" placeholder="004819204LA042" required>
                    </div>
                    <div class="col-md-6">
                        <label for="lg-res-room-type" class="form-label">Categoria de Quarto</label>
                        <select id="lg-res-room-type" class="form-select" required>
                            <option value="standard" data-rate="95000">Standard — 95.000 Kz / noite</option>
                            <option value="deluxe" data-rate="145000" selected>Deluxe Vista Baía — 145.000 Kz / noite</option>
                            <option value="executive" data-rate="230000">Suite Executiva — 230.000 Kz / noite</option>
                            <option value="presidential" data-rate="420000">Suite Presidencial — 420.000 Kz / noite</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="lg-res-payment" class="form-label">Método de Pagamento</label>
                        <select id="lg-res-payment" class="form-select" required>
                            <option value="Multicaixa Express">Multicaixa Express</option>
                            <option value="TPA">TPA (Multicaixa)</option>
                            <option value="Transferência">Transferência Bancária</option>
                            <option value="Dinheiro">Dinheiro (Kz)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="lg-res-checkin" class="form-label">Data de Check-in</label>
                        <input id="lg-res-checkin" type="date" class="form-control lg-mono" value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="lg-res-checkout" class="form-label">Data de Check-out</label>
                        <input id="lg-res-checkout" type="date" class="form-control lg-mono" value="{{ now()->addDays(2)->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-12">
                        <span class="form-label d-block">Serviços Opcionais</span>
                        <div class="d-flex flex-wrap gap-3">
                            <label class="d-inline-flex align-items-center gap-2" style="font-size:0.84rem;cursor:pointer;">
                                <input type="checkbox" class="lg-res-service-check" data-price="35000">
                                <span>Transfer Aeroporto (<span class="lg-mono">35.000 Kz</span>)</span>
                            </label>
                            <label class="d-inline-flex align-items-center gap-2" style="font-size:0.84rem;cursor:pointer;">
                                <input type="checkbox" class="lg-res-service-check" data-price="25000">
                                <span>Pequeno-almoço Executivo (<span class="lg-mono">25.000 Kz</span>)</span>
                            </label>
                            <label class="d-inline-flex align-items-center gap-2" style="font-size:0.84rem;cursor:pointer;">
                                <input type="checkbox" class="lg-res-service-check" data-price="45000">
                                <span>Acesso Spa Miradouro (<span class="lg-mono">45.000 Kz</span>)</span>
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="lg-summary-box">
                            <div>
                                <div style="font-size:0.74rem;color:var(--lg-ink-muted);text-transform:uppercase;letter-spacing:0.06em;">Estadia Estimada</div>
                                <div id="lg-res-nights" class="lg-mono" style="font-weight:600;font-size:0.95rem;">2 noites</div>
                            </div>
                            <div class="text-end">
                                <div style="font-size:0.74rem;color:var(--lg-ink-muted);text-transform:uppercase;letter-spacing:0.06em;">Total Previsto</div>
                                <div id="lg-res-total" class="lg-mono" style="font-weight:700;font-size:1.25rem;color:var(--lg-ink);">290.000 Kz</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lg-modal-footer">
                <button type="button" class="btn btn-secondary" data-lg-close>Cancelar</button>
                <button type="submit" class="btn btn-primary">Confirmar Reserva</button>
            </div>
        </form>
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
            { title: 'Painel Principal', subtitle: 'Visão geral, KPIs e movimentos do dia', category: 'Visão Geral', url: @json(route('admin.dashboard')) },
            { title: 'Mapa de Quartos', subtitle: 'Estado dos quartos por piso e disponibilidade', category: 'Operações', url: @json(route('admin.rooms.index')) },
            { title: 'Tipos de Quarto', subtitle: 'Standard, Deluxe Vista Baía, Suites e tarifas', category: 'Operações', url: @json(route('admin.room-types.index')) },
            { title: 'Reservas', subtitle: 'Lista de reservas, filtros e nova reserva', category: 'Operações', url: @json(route('admin.reservations.index')) },
            { title: 'Check-in / Check-out', subtitle: 'Chegadas, partidas e recepção do dia', category: 'Operações', url: @json(route('admin.checkin.index')) },
            { title: 'Serviços & Consumos', subtitle: 'Restaurante, Spa, Transfer e consumos em quarto', category: 'Operações', url: @json(route('admin.services.index')) },
            { title: 'Hóspedes', subtitle: 'Base de hóspedes, BI/Passaporte e nacionalidade', category: 'Clientes', url: @json(route('admin.guests.index')) },
            { title: 'Clientes', subtitle: 'Registo comercial e relatórios de clientes', category: 'Clientes', url: @json(route('admin.clients.index')) },
            { title: 'Funcionários', subtitle: 'Equipa do Hotel Miradouro e turnos', category: 'Equipa', url: @json(route('admin.employees.index')) },
            { title: 'Pagamentos & Facturas', subtitle: 'Multicaixa Express, TPA, Transferência e Dinheiro', category: 'Financeiro', url: @json(route('admin.payments.index')) },
            { title: 'Métodos de Pagamento', subtitle: 'Configuração de meios de pagamento aceites', category: 'Financeiro', url: @json(route('admin.payment-methods.index')) },
            { title: 'Relatórios', subtitle: 'Centro de relatórios operacionais e financeiros', category: 'Financeiro', url: @json(route('admin.reports.index')) },
            { title: 'Definições & Perfil', subtitle: 'Configuração da unidade Hotel Miradouro', category: 'Sistema', url: @json(route('admin.settings.index')) },
            { title: 'Perfis de Acesso', subtitle: 'Perfis operacionais dos utilizadores', category: 'Sistema', url: @json(route('admin.profiles.index')) },
            { title: 'Quarto 402 · Deluxe Vista Baía', subtitle: 'Ocupado · Dra. Esperança Tchindombe', category: 'Quarto', url: @json(route('admin.rooms.index')) },
            { title: 'Quarto 501 · Suite Presidencial', subtitle: 'Disponível · 420.000 Kz / noite', category: 'Quarto', url: @json(route('admin.rooms.index')) }
        ];
    </script>
    <script src="{{ asset('assest/vendor/global/global.min.js') }}"></script>
    <script src="{{ asset('assest/vendor/chart.js/Chart.bundle.min.js') }}"></script>
    <script src="{{ asset('assest/js/liquid-glass.js') }}"></script>
    @stack('scripts')
</body>
</html>
