@extends('layouts.main')

@section('title', 'Visualização & Detalhes do Quarto ' . $room->room_number)
@section('page_title', 'Visualização & Detalhes do Quarto')

@section('content')
    @php
        $primaryImage = $room->image
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($room->image)
            : asset('assest/images/roomgrid-img/pic-1.jpg');

        $secondaryImage = $room->roomType?->image
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($room->roomType->image)
            : asset('assest/images/roomgrid-img/pic-2.jpg');

        $tertiaryImage = asset('assest/images/roomgrid-img/pic-4.jpg');

        $galleryImages = array_values(array_unique([
            $primaryImage,
            $secondaryImage,
            $tertiaryImage,
        ]));

        if (count($galleryImages) < 3) {
            $galleryImages[] = asset('assest/images/roomgrid-img/pic-5.jpg');
        }

        $hospitalityImage = file_exists(public_path('assest/images/room-hospitality.jpg'))
            ? asset('assest/images/room-hospitality.jpg')
            : asset('assest/images/roomgrid-img/pic-5.jpg');

        $featureNames = $room->roomType?->features?->pluck('name')->values() ?? collect();
        $primaryFeatures = $featureNames->take(3)->implode(', ');
        $extraFeatures = $featureNames->slice(3)->implode(', ');

        $statusPillClass = match ($room->status) {
            \App\Enums\RoomStatus::Available => 'lg-pill-emerald',
            \App\Enums\RoomStatus::Occupied => 'lg-pill-crimson',
            \App\Enums\RoomStatus::Reserved => 'lg-pill-gold',
            \App\Enums\RoomStatus::Cleaning, \App\Enums\RoomStatus::Maintenance => 'lg-pill-amber',
            default => 'lg-pill-slate',
        };
    @endphp

    <div class="container-fluid px-0">
        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        {{-- Top Section Title & Room Number --}}
        <section class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                    <h2 class="mb-0" style="font-size:1.45rem;font-weight:700;letter-spacing:-0.025em;">
                        Visualização &amp; Detalhes do Quarto
                    </h2>
                    <span class="lg-pill {{ $statusPillClass }}">{{ $room->status->label() }}</span>
                </div>
                <p class="mb-0" style="color:var(--lg-ink-secondary);font-size:0.86rem;">
                    {{ $room->roomType?->name ?? 'Categoria não definida' }} · Código
                    <span class="lg-mono" style="color:var(--lg-gold);">{{ $room->room_code }}</span>
                </p>
            </div>

            <div class="d-flex align-items-center flex-wrap gap-3">
                <div class="text-end">
                    <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--lg-ink-muted);">
                        Identificação
                    </div>
                    <div class="lg-mono" style="font-size:1.05rem;font-weight:700;color:var(--lg-ink);">
                        Quarto Nº : {{ $room->room_number }}
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-secondary btn-sm">Editar quarto</a>
                    <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary btn-sm">Voltar à grelha</a>
                </div>
            </div>
        </section>

        {{-- Top Row: Hero Gallery + Features & Specifications --}}
        <section class="lg-room-detail-top mb-4">
            {{-- Left: Interactive Hero Image Gallery --}}
            <div class="lg-room-hero">
                <img
                    id="lg-room-hero-img"
                    src="{{ $galleryImages[0] }}"
                    alt="Quarto {{ $room->room_number }}"
                    class="lg-room-hero-img"
                >

                <div class="lg-room-hero-pills">
                    <span class="lg-room-hero-pill lg-mono">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                        {{ number_format((float) $room->effective_price, 0, ',', '.') }} Kz/noite
                    </span>
                    <span class="lg-room-hero-pill">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8"/><path d="M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4"/><path d="M2 18h20"/>
                        </svg>
                        {{ $room->capacity }} {{ $room->capacity === 1 ? 'Hóspede' : 'Hóspedes' }}
                    </span>
                    <span class="lg-room-hero-pill">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/>
                        </svg>
                        {{ $room->floor }}º Piso
                    </span>
                </div>

                <div class="lg-room-thumbs" role="group" aria-label="Galeria do quarto">
                    @foreach (array_slice($galleryImages, 0, 3) as $index => $thumbUrl)
                        <button
                            type="button"
                            class="lg-room-thumb {{ $index === 0 ? 'is-active' : '' }}"
                            data-room-thumb="{{ $thumbUrl }}"
                            aria-label="Ver imagem {{ $index + 1 }} do quarto {{ $room->room_number }}"
                        >
                            <img src="{{ $thumbUrl }}" alt="Vista {{ $index + 1 }} do quarto {{ $room->room_number }}">
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Right: Room Features & Specifications Card --}}
            <aside class="glass-card lg-room-specs-card">
                <div class="lg-room-specs-header">
                    <h3 class="mb-0" style="font-size:1rem;font-weight:650;">Quarto &amp; Comodidades</h3>
                    <span class="lg-pill lg-pill-gold lg-mono">{{ $room->room_code }}</span>
                </div>

                <ul class="lg-room-spec-list">
                    <li>
                        <a
                            href="{{ $room->roomType ? route('admin.room-types.show', $room->roomType) : route('admin.rooms.edit', $room) }}"
                            class="lg-room-spec-item"
                        >
                            <span class="lg-room-spec-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/>
                                </svg>
                            </span>
                            <div class="lg-room-spec-body">
                                <div class="lg-room-spec-title">Categoria do Quarto</div>
                                <div class="lg-room-spec-sub">{{ $room->roomType?->name ?? 'Standard' }} · Quarto {{ $room->room_number }}</div>
                            </div>
                            <svg class="lg-room-spec-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="lg-room-spec-item">
                            <span class="lg-room-spec-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8"/><path d="M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4"/><path d="M2 18h20"/>
                                </svg>
                            </span>
                            <div class="lg-room-spec-body">
                                <div class="lg-room-spec-title">Capacidade &amp; Acomodação</div>
                                <div class="lg-room-spec-sub">Até {{ $room->capacity }} {{ $room->capacity === 1 ? 'hóspede' : 'hóspedes' }} · {{ $room->floor }}º piso</div>
                            </div>
                            <svg class="lg-room-spec-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="lg-room-spec-item">
                            <span class="lg-room-spec-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                </svg>
                            </span>
                            <div class="lg-room-spec-body">
                                <div class="lg-room-spec-title">Tarifa Efectiva</div>
                                <div class="lg-room-spec-sub lg-mono">
                                    {{ number_format((float) $room->effective_price, 2, ',', '.') }} Kz
                                    {{ $room->price_per_night_override === null ? '(categoria)' : '(personalizada)' }}
                                </div>
                            </div>
                            <svg class="lg-room-spec-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="lg-room-spec-item">
                            <span class="lg-room-spec-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" x2="12.01" y1="20" y2="20"/>
                                </svg>
                            </span>
                            <div class="lg-room-spec-body">
                                <div class="lg-room-spec-title">Tecnologia &amp; Climatização</div>
                                <div class="lg-room-spec-sub">{{ $primaryFeatures !== '' ? $primaryFeatures : 'Wi-Fi, Ar condicionado, Televisão' }}</div>
                            </div>
                            <svg class="lg-room-spec-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="lg-room-spec-item">
                            <span class="lg-room-spec-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
                                </svg>
                            </span>
                            <div class="lg-room-spec-body">
                                <div class="lg-room-spec-title">Estado Operacional</div>
                                <div class="lg-room-spec-sub">{{ $room->status->label() }} · Registado em {{ $room->created_at->format('d/m/Y') }}</div>
                            </div>
                            <svg class="lg-room-spec-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </a>
                    </li>

                    <li>
                        <a
                            href="{{ auth()->user()->hasPermission('services.manage') ? route('admin.services.index') : route('admin.rooms.edit', $room) }}"
                            class="lg-room-spec-item"
                        >
                            <span class="lg-room-spec-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 18h20"/><path d="M4 18a8 8 0 0 1 16 0"/><path d="M12 10V7"/><path d="M10 7h4"/>
                                </svg>
                            </span>
                            <div class="lg-room-spec-body">
                                <div class="lg-room-spec-title">Comodidades &amp; Serviços</div>
                                <div class="lg-room-spec-sub">{{ $extraFeatures !== '' ? $extraFeatures : 'Serviço de quarto, Minibar e Governança' }}</div>
                            </div>
                            <svg class="lg-room-spec-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </a>
                    </li>
                </ul>
            </aside>
        </section>

        {{-- Bottom Row: Details & Calendar + Hospitality Card + Advance Bookings --}}
        <section class="lg-room-detail-bottom">
            {{-- Left: Details, Descriptions & Interactive Calendar --}}
            <article class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h3 class="card-title mb-0">Detalhes, Descrições &amp; Outros</h3>
                    <span class="lg-mono" style="font-size:0.78rem;color:var(--lg-gold);">
                        {{ number_format((float) $room->effective_price, 2, ',', '.') }} Kz / noite
                    </span>
                </div>
                <div class="card-body">
                    <div class="lg-room-overview-split">
                        <div>
                            <h4 style="font-size:0.86rem;font-weight:650;margin-bottom:12px;color:var(--lg-gold);">
                                Resumo do Quarto
                            </h4>
                            <ul class="lg-room-kv-list">
                                <li><span>Quarto:</span> <strong>Quarto {{ $room->room_number }}</strong></li>
                                <li><span>Tipo:</span> <strong>{{ $room->roomType?->name ?? '—' }}</strong></li>
                                <li><span>Capacidade:</span> <strong>{{ $room->capacity }} {{ $room->capacity === 1 ? 'hóspede' : 'hóspedes' }}</strong></li>
                                <li><span>Piso:</span> <strong class="lg-mono">{{ $room->floor }}º Piso</strong></li>
                                <li><span>Registo:</span> <strong class="lg-mono">{{ $room->created_at->format('d/m/Y') }}</strong></li>
                            </ul>

                            <h4 style="font-size:0.86rem;font-weight:650;margin-bottom:8px;color:var(--lg-gold);">
                                Descrição &amp; outros
                            </h4>
                            <p class="mb-0" style="font-size:0.84rem;line-height:1.65;color:var(--lg-ink-secondary);">
                                {{ $room->description ?: ($room->roomType?->description ?: 'Quarto projectado para oferecer máximo conforto, privacidade e acabamento superior durante toda a estadia.') }}
                            </p>
                        </div>

                        <div>
                            <h4 style="font-size:0.86rem;font-weight:650;margin-bottom:12px;color:var(--lg-gold);">
                                Calendário
                            </h4>
                            <div class="lg-room-calendar" id="lg-room-calendar">
                                <div class="lg-cal-nav">
                                    <button type="button" class="lg-cal-nav-btn" data-cal-prev aria-label="Mês anterior">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m15 18-6-6 6-6"/>
                                        </svg>
                                    </button>
                                    <span class="lg-cal-month" id="lg-cal-month-label"></span>
                                    <button type="button" class="lg-cal-nav-btn" data-cal-next aria-label="Mês seguinte">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m9 18 6-6-6-6"/>
                                        </svg>
                                    </button>
                                </div>

                                <div class="lg-cal-weekdays" aria-hidden="true">
                                    <span>Dom</span>
                                    <span>Seg</span>
                                    <span>Ter</span>
                                    <span>Qua</span>
                                    <span>Qui</span>
                                    <span>Sex</span>
                                    <span>Sáb</span>
                                </div>

                                <div class="lg-cal-grid" id="lg-cal-grid"></div>

                                <div class="lg-cal-legend">
                                    <span>
                                        <span class="lg-cal-dot lg-cal-dot-booked"></span>
                                        Reservado
                                    </span>
                                    <span>
                                        <span class="lg-cal-dot lg-cal-dot-today"></span>
                                        Hoje
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            {{-- Middle: Hospitality / Featured Service Card --}}
            <article class="glass-card lg-room-service-card justify-content-between">
                <div>
                    <div class="lg-room-service-photo">
                        <img
                            src="{{ $hospitalityImage }}"
                            alt="{{ $featuredService?->name ?? 'Pequeno-almoço e serviço de quarto' }}"
                        >
                    </div>
                    <h4 style="font-size:0.95rem;font-weight:650;line-height:1.35;margin-bottom:8px;">
                        {{ $featuredService?->name ?? 'Pequeno-almoço & Serviço de Quarto' }}
                    </h4>
                    <p class="mb-0" style="font-size:0.8rem;color:var(--lg-ink-secondary);line-height:1.5;">
                        @if ($featuredService)
                            Disponível para consumo neste quarto por
                            <strong class="lg-mono" style="color:var(--lg-gold-bright);">{{ number_format((float) $featuredService->unit_price, 0, ',', '.') }} Kz</strong>.
                        @else
                            Serviço de hospitalidade disponível diariamente para os hóspedes deste quarto.
                        @endif
                    </p>
                </div>

                @if (auth()->user()->hasPermission('services.manage'))
                    <div class="pt-3 mt-3 border-top">
                        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary btn-sm w-100">
                            Ver catálogo de serviços
                        </a>
                    </div>
                @endif
            </article>

            {{-- Right: Advance Bookings Card --}}
            <aside class="glass-card lg-room-bookings-card justify-content-between">
                <div>
                    <div class="lg-room-specs-header">
                        <h3 class="mb-0" style="font-size:1rem;font-weight:650;">Reservas Agendadas</h3>
                        <span class="lg-pill lg-pill-gold lg-mono">{{ $upcomingBookings->count() }}</span>
                    </div>

                    @forelse ($upcomingBookings as $booking)
                        @php
                            $guestName = $booking->reservation?->guest?->name ?? 'Hóspede';
                            $initials = collect(explode(' ', trim($guestName)))
                                ->filter()
                                ->take(2)
                                ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
                                ->implode('') ?: 'HS';
                        @endphp
                        <a href="{{ route('admin.reservations.index') }}" class="lg-booking-row">
                            <span class="lg-booking-avatar">{{ $initials }}</span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="text-truncate" style="font-size:0.84rem;font-weight:600;">{{ $guestName }}</div>
                                <div class="lg-mono" style="font-size:0.73rem;color:var(--lg-ink-muted);">
                                    {{ $booking->check_in_date?->format('d/m') }} – {{ $booking->check_out_date?->format('d/m') }}
                                    @if ($booking->reservation?->code)
                                        · {{ $booking->reservation->code }}
                                    @endif
                                </div>
                            </div>
                            <span class="lg-booking-arrow" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 17 17 7"/><path d="M7 7h10v10"/>
                                </svg>
                            </span>
                        </a>
                    @empty
                        <div class="py-4 text-center">
                            <p class="mb-1" style="font-size:0.84rem;color:var(--lg-ink-secondary);">
                                Sem reservas futuras para este quarto.
                            </p>
                            <small style="color:var(--lg-ink-muted);">
                                O quarto encontra-se livre no calendário próximo.
                            </small>
                        </div>
                    @endforelse
                </div>

                <div class="pt-3 mt-3 border-top">
                    @if (auth()->user()->hasPermission('reservations.manage'))
                        <a href="{{ route('admin.reservations.index') }}#new-reservation" class="btn btn-primary w-100 rounded-pill">
                            Nova Reserva
                        </a>
                    @else
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-primary w-100 rounded-pill">
                            Editar Quarto
                        </a>
                    @endif
                </div>
            </aside>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        /* 1. Gallery Thumbnail Switcher */
        const heroImg = document.getElementById('lg-room-hero-img');
        const thumbs = document.querySelectorAll('[data-room-thumb]');

        thumbs.forEach((btn) => {
            btn.addEventListener('click', () => {
                const nextSrc = btn.getAttribute('data-room-thumb');
                if (!heroImg || !nextSrc) {
                    return;
                }
                heroImg.style.opacity = '0.45';
                setTimeout(() => {
                    heroImg.src = nextSrc;
                    heroImg.style.opacity = '1';
                }, 120);
                thumbs.forEach((el) => el.classList.toggle('is-active', el === btn));
            });
        });

        /* 2. Interactive Room Occupancy Calendar */
        const bookings = @json($calendarBookings);
        const gridEl = document.getElementById('lg-cal-grid');
        const labelEl = document.getElementById('lg-cal-month-label');
        const prevBtn = document.querySelector('[data-cal-prev]');
        const nextBtn = document.querySelector('[data-cal-next]');

        if (!gridEl || !labelEl) {
            return;
        }

        const monthNames = [
            'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
            'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
        ];

        const today = new Date();
        let currentYear = today.getFullYear();
        let currentMonth = today.getMonth();

        const formatIsoDate = (year, month, day) => {
            const m = String(month + 1).padStart(2, '0');
            const d = String(day).padStart(2, '0');
            return `${year}-${m}-${d}`;
        };

        const findBookingForDate = (isoDate) => {
            return bookings.find((b) => isoDate >= b.check_in && isoDate < b.check_out) || null;
        };

        const renderCalendar = () => {
            labelEl.textContent = `${monthNames[currentMonth]} ${currentYear}`;
            const firstWeekday = new Date(currentYear, currentMonth, 1).getDay();
            const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
            const todayIso = formatIsoDate(today.getFullYear(), today.getMonth(), today.getDate());

            let html = '';
            for (let i = 0; i < firstWeekday; i++) {
                html += '<span></span>';
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const iso = formatIsoDate(currentYear, currentMonth, day);
                const booking = findBookingForDate(iso);
                const isToday = iso === todayIso;
                const classes = ['lg-cal-day'];
                if (booking) classes.push('is-booked');
                if (isToday) classes.push('is-today');

                const titleAttr = booking
                    ? ` title="Reservado: ${String(booking.guest).replace(/"/g, '&quot;')} (${String(booking.code).replace(/"/g, '&quot;')})"`
                    : (isToday ? ' title="Hoje"' : '');

                html += `<span class="${classes.join(' ')}"${titleAttr}>${String(day).padStart(2, '0')}</span>`;
            }

            gridEl.innerHTML = html;
        };

        prevBtn?.addEventListener('click', () => {
            currentMonth -= 1;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear -= 1;
            }
            renderCalendar();
        });

        nextBtn?.addEventListener('click', () => {
            currentMonth += 1;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear += 1;
            }
            renderCalendar();
        });

        renderCalendar();
    });
</script>
@endpush
