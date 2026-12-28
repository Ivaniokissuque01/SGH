<header class="lg-topbar">
    <div class="lg-topbar-left">
        <button id="lg-mobile-menu-btn" type="button" class="lg-mobile-menu-btn" aria-label="Abrir menu de navegação">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/>
            </svg>
        </button>

        <div class="lg-page-heading">
            <nav class="lg-breadcrumbs" aria-label="Navegação estrutural">
                <a href="{{ route('admin.dashboard') }}">{{ $hotelSettings['name'] }}</a>
                <span aria-hidden="true">/</span>
                <span>@yield('page_title', 'Painel Principal')</span>
            </nav>
            <h1 class="lg-page-title">@yield('page_title', 'Painel Principal')</h1>
        </div>
    </div>

    <div class="lg-topbar-right">
        <button type="button" class="lg-search-trigger" data-lg-open-cmd aria-label="Abrir pesquisa rápida">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
            <span>Pesquisar quartos, hóspedes...</span>
            <span class="lg-kbd">Ctrl+K</span>
        </button>

        <div class="lg-shift-pill">
            <span class="lg-shift-dot" aria-hidden="true"></span>
            <span class="lg-mono">{{ now()->format('d/m/Y') }}</span>
            <span>·</span>
            <span>{{ $hotelSettings['name'] }}</span>
        </div>

        @if (auth()->user()->hasPermission('reservations.manage'))
            <a href="{{ route('admin.reservations.index') }}#new-reservation" class="btn btn-primary btn-sm d-none d-md-inline-flex">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"/><path d="M12 5v14"/>
                </svg>
                <span>Nova Reserva</span>
            </a>
        @endif

        {{-- Notifications Dropdown --}}
        @if ($canViewHeaderNotifications)
            <div class="dropdown">
                <button type="button" class="lg-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notificações operacionais">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                    </svg>
                    @if ($headerNotifications->isNotEmpty())
                        <span class="lg-notif-dot" aria-hidden="true"></span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-end" style="width:320px;">
                    <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                        <strong style="font-size:0.84rem;">Movimentos Recentes</strong>
                        <span class="lg-pill lg-pill-gold">{{ $headerNotifications->count() }}</span>
                    </div>
                    @forelse ($headerNotifications as $notification)
                        <a class="dropdown-item py-2" href="{{ $notification['url'] }}">
                            <div style="font-weight:600;font-size:0.82rem;">{{ $notification['title'] }}</div>
                            <div style="font-size:0.74rem;color:var(--lg-ink-muted);">{{ $notification['description'] }}</div>
                        </a>
                    @empty
                        <div class="dropdown-item-text py-3 text-muted">Não há movimentos recentes para apresentar.</div>
                    @endforelse
                </div>
            </div>
        @endif

        {{-- Profile Menu --}}
        <div class="dropdown">
            <button type="button" class="lg-profile-trigger" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="lg-avatar">HM</span>
                <span class="lg-profile-meta">
                    <span class="lg-profile-name">{{ auth()->user()->display_name }}</span>
                    <span class="lg-profile-role">Acesso total (temporário)</span>
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                @if (auth()->user()->hasPermission('settings.manage'))
                    <li><a class="dropdown-item" href="{{ route('admin.settings.index') }}">Definições</a></li>
                @endif
                @if (auth()->user()->hasPermission('reports.view'))
                    <li><a class="dropdown-item" href="{{ route('admin.reports.index') }}">Centro de Relatórios</a></li>
                @endif
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item" type="submit">Terminar sessão</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
