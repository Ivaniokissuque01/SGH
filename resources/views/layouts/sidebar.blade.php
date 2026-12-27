<aside id="lg-sidebar" class="lg-sidebar" aria-label="Menu principal">
    <div class="lg-sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="lg-brand-link">
            <span class="lg-brand-mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/>
                </svg>
            </span>
            <span class="lg-brand-text">
                <span class="lg-brand-name">{{ $hotelSettings['name'] }}</span>
                <span class="lg-brand-sub">Gestão Hoteleira</span>
            </span>
        </a>
        <button id="lg-sidebar-collapse" type="button" class="lg-sidebar-collapse-btn" aria-label="Recolher ou expandir barra lateral" title="Recolher barra lateral">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="18" height="18" x="3" y="3" rx="3"/><path d="M9 3v18"/>
            </svg>
        </button>
    </div>

    <nav class="lg-sidebar-scroll">
        @if (auth()->user()->hasPermission('dashboard.view'))
            <div class="lg-nav-group">
                <div class="lg-nav-group-label">Visão Geral</div>
                <ul class="lg-nav-list">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="lg-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="7" height="9" x="3" y="3" rx="1.5"/><rect width="7" height="5" x="14" y="3" rx="1.5"/><rect width="7" height="9" x="14" y="12" rx="1.5"/><rect width="7" height="5" x="3" y="16" rx="1.5"/>
                            </svg>
                            <span class="lg-nav-text">Painel Principal</span>
                        </a>
                    </li>
                </ul>
            </div>
        @endif

        @if (auth()->user()->hasPermission('rooms.manage')
            || auth()->user()->hasPermission('room-types.manage')
            || auth()->user()->hasPermission('reservations.manage')
            || auth()->user()->hasPermission('stays.manage')
            || auth()->user()->hasPermission('services.manage'))
            <div class="lg-nav-group">
                <div class="lg-nav-group-label">Operações</div>
                <ul class="lg-nav-list">
                    @if (auth()->user()->hasPermission('rooms.manage'))
                        <li>
                            <a href="{{ route('admin.rooms.index') }}" class="lg-nav-link {{ request()->routeIs('admin.rooms.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8"/><path d="M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4"/><path d="M2 18h20"/>
                                </svg>
                                <span class="lg-nav-text">Mapa de Quartos</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user()->hasPermission('room-types.manage'))
                        <li>
                            <a href="{{ route('admin.room-types.index') }}" class="lg-nav-link {{ request()->routeIs('admin.room-types.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>
                                </svg>
                                <span class="lg-nav-text">Tipos de Quarto</span>
                            </a>
                            <ul class="lg-nav-sublist">
                                <li><a href="{{ route('admin.room-types.index') }}" class="lg-nav-sublink {{ request()->routeIs('admin.room-types.index') ? 'is-active' : '' }}">Listar tipos de quarto</a></li>
                                <li><a href="{{ route('admin.room-types.create') }}" class="lg-nav-sublink {{ request()->routeIs('admin.room-types.create') ? 'is-active' : '' }}">Cadastrar tipo de quarto</a></li>
                            </ul>
                        </li>
                    @endif
                    @if (auth()->user()->hasPermission('reservations.manage'))
                        <li>
                            <a href="{{ route('admin.reservations.index') }}" class="lg-nav-link {{ request()->routeIs('admin.reservations.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/>
                                </svg>
                                <span class="lg-nav-text">Reservas</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user()->hasPermission('stays.manage'))
                        <li>
                            <a href="{{ route('admin.checkin.index') }}" class="lg-nav-link {{ request()->routeIs('admin.checkin.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/>
                                </svg>
                                <span class="lg-nav-text">Check-in / Check-out</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user()->hasPermission('services.manage'))
                        <li>
                            <a href="{{ route('admin.services.index') }}" class="lg-nav-link {{ request()->routeIs('admin.services.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12h20"/><path d="M20 12v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8"/><path d="m4 8 16-4"/>
                                </svg>
                                <span class="lg-nav-text">Serviços & Consumos</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        @endif

        @if (auth()->user()->hasPermission('guests.manage') || auth()->user()->hasPermission('employees.manage'))
            <div class="lg-nav-group">
                <div class="lg-nav-group-label">Clientes & Equipa</div>
                <ul class="lg-nav-list">
                    @if (auth()->user()->hasPermission('guests.manage'))
                        <li>
                            <a href="{{ route('admin.guests.index') }}" class="lg-nav-link {{ request()->routeIs('admin.guests.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                </svg>
                                <span class="lg-nav-text">Hóspedes & Clientes</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user()->hasPermission('employees.manage'))
                        <li>
                            <a href="{{ route('admin.employees.index') }}" class="lg-nav-link {{ request()->routeIs('admin.employees.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="18" x="3" y="4" rx="2"/><circle cx="12" cy="10" r="3"/><path d="M7 20v-1a4 4 0 0 1 4-4h2a4 4 0 0 1 4 4v1"/>
                                </svg>
                                <span class="lg-nav-text">Funcionários</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        @endif

        @if (auth()->user()->hasPermission('payments.manage') || auth()->user()->hasPermission('reports.view'))
            <div class="lg-nav-group">
                <div class="lg-nav-group-label">Financeiro</div>
                <ul class="lg-nav-list">
                    @if (auth()->user()->hasPermission('payments.manage'))
                        <li>
                            <a href="{{ route('admin.payments.index') }}" class="lg-nav-link {{ request()->routeIs('admin.payments.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>
                                </svg>
                                <span class="lg-nav-text">Pagamentos & Facturas</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.payment-methods.index') }}" class="lg-nav-link {{ request()->routeIs('admin.payment-methods.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/>
                                </svg>
                                <span class="lg-nav-text">Métodos de Pagamento</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user()->hasPermission('reports.view'))
                        <li>
                            <a href="{{ route('admin.reports.index') }}" class="lg-nav-link {{ request()->routeIs('admin.reports.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>
                                </svg>
                                <span class="lg-nav-text">Relatórios</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        @endif
    </nav>

    @if (auth()->user()->hasPermission('settings.manage')
        || auth()->user()->hasPermission('users.manage'))
        <div class="lg-sidebar-footer">
            <div class="lg-nav-group-label" style="padding-top:0;">Sistema</div>
            <ul class="lg-nav-list">
                @if (auth()->user()->hasPermission('settings.manage'))
                    <li>
                        <a href="{{ route('admin.settings.index') }}" class="lg-nav-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83"/>
                            </svg>
                            <span class="lg-nav-text">Definições</span>
                        </a>
                    </li>
                @endif
                @if (auth()->user()->hasPermission('users.manage'))
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="lg-nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="9" cy="8" r="4"/><path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                            </svg>
                            <span class="lg-nav-text">Contas de Acesso</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    @endif
</aside>
