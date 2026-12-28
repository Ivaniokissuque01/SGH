<aside id="lg-sidebar" class="lg-sidebar" aria-label="Menu principal">
    <div class="lg-sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="lg-brand-link">
            <span class="lg-brand-mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 21V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v15" fill="currentColor" fill-opacity="0.16"/>
                    <path d="M2 21h20"/>
                    <path d="M9 21v-4a3 3 0 0 1 6 0v4"/>
                    <path d="M8 8h.01M12 8h.01M16 8h.01M8 12h.01M12 12h.01M16 12h.01"/>
                </svg>
            </span>
            <span class="lg-brand-text">
                <span class="lg-brand-name">{{ $hotelSettings['name'] }}</span>
                <span class="lg-brand-sub">Gestão Hoteleira</span>
            </span>
        </a>
        <button id="lg-sidebar-collapse" type="button" class="lg-sidebar-collapse-btn" aria-label="Recolher ou expandir barra lateral" title="Recolher barra lateral">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="18" height="18" x="3" y="3" rx="3" fill="currentColor" fill-opacity="0.08"/>
                <path d="M9 3v18"/>
                <path d="m15 9-3 3 3 3"/>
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
                                <path d="M3 10.5 12 3l9 7.5V20a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 20v-9.5Z" fill="currentColor" fill-opacity="0.14"/>
                                <path d="M9.5 21.5v-6a2.5 2.5 0 0 1 5 0v6"/>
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
                                    <path d="M3 12a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5H3v-5Z" fill="currentColor" fill-opacity="0.14"/>
                                    <path d="M5 10V6.5A1.5 1.5 0 0 1 6.5 5h11A1.5 1.5 0 0 1 19 6.5V10"/>
                                    <path d="M7.5 10V8.5A1 1 0 0 1 8.5 7.5h2A1 1 0 0 1 11.5 8.5V10"/>
                                    <path d="M12.5 10V8.5A1 1 0 0 1 13.5 7.5h2A1 1 0 0 1 16.5 8.5V10"/>
                                    <path d="M3 17v2.5M21 17v2.5"/>
                                </svg>
                                <span class="lg-nav-text">Mapa de Quartos</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user()->hasPermission('room-types.manage'))
                        <li>
                            <a href="{{ route('admin.room-types.index') }}" class="lg-nav-link {{ request()->routeIs('admin.room-types.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7.5 12 3l8 4.5-8 4.5-8-4.5Z" fill="currentColor" fill-opacity="0.18"/>
                                    <path d="m4 12 8 4.5 8-4.5"/>
                                    <path d="m4 16.5 8 4.5 8-4.5"/>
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
                                    <rect width="18" height="16" x="3" y="5" rx="2.5" fill="currentColor" fill-opacity="0.12"/>
                                    <path d="M8 3v4M16 3v4M3 10h18"/>
                                    <path d="m9.5 15 1.8 1.8 3.7-3.8"/>
                                </svg>
                                <span class="lg-nav-text">Reservas</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user()->hasPermission('stays.manage'))
                        <li>
                            <a href="{{ route('admin.checkin.index') }}" class="lg-nav-link {{ request()->routeIs('admin.checkin.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="8" cy="12" r="4" fill="currentColor" fill-opacity="0.16"/>
                                    <path d="M12 12h9"/>
                                    <path d="M18 12v3"/>
                                    <path d="M15 12v2"/>
                                    <circle cx="8" cy="12" r="1"/>
                                </svg>
                                <span class="lg-nav-text">Check-in / Check-out</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user()->hasPermission('services.manage'))
                        <li>
                            <a href="{{ route('admin.services.index') }}" class="lg-nav-link {{ request()->routeIs('admin.services.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 17a8 8 0 0 1 16 0H4Z" fill="currentColor" fill-opacity="0.16"/>
                                    <path d="M2 17h20"/>
                                    <path d="M4 20h16"/>
                                    <path d="M12 9V6"/>
                                    <path d="M10 6h4"/>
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
                                    <circle cx="9.5" cy="7.5" r="3.5" fill="currentColor" fill-opacity="0.16"/>
                                    <path d="M3 20a6.5 6.5 0 0 1 13 0" fill="currentColor" fill-opacity="0.10"/>
                                    <path d="M16.5 5.5a3 3 0 0 1 0 5.5"/>
                                    <path d="M18 14.5a5 5 0 0 1 3 4.5"/>
                                </svg>
                                <span class="lg-nav-text">Hóspedes & Clientes</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user()->hasPermission('employees.manage'))
                        <li>
                            <a href="{{ route('admin.employees.index') }}" class="lg-nav-link {{ request()->routeIs('admin.employees.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="16" height="15" x="4" y="6" rx="2.5" fill="currentColor" fill-opacity="0.12"/>
                                    <path d="M9 6V4.5A1.5 1.5 0 0 1 10.5 3h3A1.5 1.5 0 0 1 15 4.5V6"/>
                                    <circle cx="10" cy="12" r="2"/>
                                    <path d="M7.5 17.5a3 3 0 0 1 5 0"/>
                                    <path d="M14.5 11.5h2.5M14.5 15h2.5"/>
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
                                    <path d="M5 3.5A1.5 1.5 0 0 1 6.5 2h11A1.5 1.5 0 0 1 19 3.5V21l-2.5-1.5L14 21l-2-1.5L10 21l-2.5-1.5L5 21V3.5Z" fill="currentColor" fill-opacity="0.12"/>
                                    <path d="M9 8h6M9 12h6M9 16h3.5"/>
                                </svg>
                                <span class="lg-nav-text">Pagamentos & Facturas</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user()->hasPermission('reports.view'))
                        <li>
                            <a href="{{ route('admin.reports.index') }}" class="lg-nav-link {{ request()->routeIs('admin.reports.*') ? 'is-active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="18" x="3" y="3" rx="3" fill="currentColor" fill-opacity="0.10"/>
                                    <path d="M8 16v-3"/>
                                    <path d="M12 16V9"/>
                                    <path d="M16 16v-5"/>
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
                                <path d="M4 7h4M12 7h8M4 17h8M16 17h4" />
                                <circle cx="10" cy="7" r="2.2" fill="currentColor" fill-opacity="0.22"/>
                                <circle cx="14" cy="17" r="2.2" fill="currentColor" fill-opacity="0.22"/>
                                <path d="M4 12h10M18 12h2"/>
                                <circle cx="16" cy="12" r="2.2" fill="currentColor" fill-opacity="0.22"/>
                            </svg>
                            <span class="lg-nav-text">Definições</span>
                        </a>
                    </li>
                @endif
                @if (auth()->user()->hasPermission('users.manage'))
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="lg-nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3 5 6v5.5c0 4.5 3 8 7 9.5 4-1.5 7-5 7-9.5V6l-7-3Z" fill="currentColor" fill-opacity="0.14"/>
                                <circle cx="12" cy="11" r="1.5"/>
                                <path d="M12 12.5V15"/>
                            </svg>
                            <span class="lg-nav-text">Contas de Acesso</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    @endif
</aside>
