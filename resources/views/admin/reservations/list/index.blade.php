@extends('layouts.main')

@section('title', 'Reservas — Hotel Miradouro')
@section('page_title', 'Reservas')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;letter-spacing:-0.02em;">Gestão de Reservas</h2>
            <p class="mb-0" style="color:var(--lg-ink-secondary);">Pesquise, filtre e acompanhe todas as reservas do Hotel Miradouro.</p>
        </div>
        <button type="button" class="btn btn-primary" data-lg-open-reservation>+ Nova Reserva</button>
    </div>

    <div class="glass-card p-3 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-5">
                <label for="res-search-input" class="visually-hidden">Pesquisar reserva</label>
                <input id="res-search-input" type="search" class="form-control" placeholder="Pesquisar por código, hóspede ou categoria...">
            </div>
            <div class="col-md-7">
                <div class="lg-filter-bar justify-content-md-end" id="res-status-filters">
                    <button type="button" class="lg-filter-pill is-active" data-status="all">Todas</button>
                    <button type="button" class="lg-filter-pill" data-status="Confirmada">Confirmadas</button>
                    <button type="button" class="lg-filter-pill" data-status="Em Estadia">Em Estadia</button>
                    <button type="button" class="lg-filter-pill" data-status="Pendente">Pendentes</button>
                    <button type="button" class="lg-filter-pill" data-status="Cancelada">Canceladas</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Hóspede</th>
                        <th>Categoria</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Noites</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-end">Acções</th>
                    </tr>
                </thead>
                <tbody id="lg-reservations-tbody"></tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span id="lg-res-count" style="font-size:0.82rem;color:var(--lg-ink-muted);"></span>
            <div class="d-flex gap-2">
                <button type="button" id="lg-res-prev" class="btn btn-secondary btn-sm">Anterior</button>
                <button type="button" id="lg-res-next" class="btn btn-secondary btn-sm">Seguinte</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const reservations = [
            { code: 'MRD-2051', guest: 'Eng.º Mateus Kassoma', doc: '004819204LA042', roomType: 'Suite Presidencial', checkin: '25/12/2026', checkout: '27/12/2026', nights: 2, total: 840000, status: 'Confirmada', payment: 'Multicaixa Express' },
            { code: 'MRD-2052', guest: 'Dra. Esperança Tchindombe', doc: '005129384BA031', roomType: 'Deluxe Vista Baía', checkin: '25/12/2026', checkout: '28/12/2026', nights: 3, total: 435000, status: 'Pendente', payment: 'Transferência' },
            { code: 'MRD-2053', guest: 'João Paulo Ndalu', doc: 'N1849203', roomType: 'Standard', checkin: '25/12/2026', checkout: '27/12/2026', nights: 2, total: 190000, status: 'Confirmada', payment: 'TPA' },
            { code: 'MRD-2040', guest: 'Beatriz Lukamba', doc: '007128945LA041', roomType: 'Suite Executiva', checkin: '24/12/2026', checkout: '28/12/2026', nights: 4, total: 920000, status: 'Em Estadia', payment: 'Multicaixa Express' },
            { code: 'MRD-2044', guest: 'Henrique Mavinga', doc: '002918472LA022', roomType: 'Deluxe Vista Baía', checkin: '23/12/2026', checkout: '27/12/2026', nights: 4, total: 580000, status: 'Em Estadia', payment: 'TPA' },
            { code: 'MRD-2035', guest: 'Nádia Patrícia Quissanga', doc: '008412903LA049', roomType: 'Standard', checkin: '26/12/2026', checkout: '29/12/2026', nights: 3, total: 285000, status: 'Confirmada', payment: 'Dinheiro' },
            { code: 'MRD-2029', guest: 'Fernando José Kalunga', doc: '001928374LA012', roomType: 'Deluxe Vista Baía', checkin: '22/12/2026', checkout: '24/12/2026', nights: 2, total: 290000, status: 'Cancelada', payment: 'Transferência' }
        ];

        const pillMap = {
            'Confirmada': 'lg-pill-emerald',
            'Em Estadia': 'lg-pill-gold',
            'Pendente': 'lg-pill-amber',
            'Cancelada': 'lg-pill-crimson'
        };

        let activeStatus = 'all';
        let query = '';
        let page = 1;
        const perPage = 5;

        const tbody = document.getElementById('lg-reservations-tbody');
        const countEl = document.getElementById('lg-res-count');

        const render = () => {
            const filtered = reservations.filter((item) => {
                const matchStatus = activeStatus === 'all' || item.status === activeStatus;
                const q = query.trim().toLowerCase();
                const matchQuery = !q || item.code.toLowerCase().includes(q) || item.guest.toLowerCase().includes(q) || item.roomType.toLowerCase().includes(q);
                return matchStatus && matchQuery;
            });

            const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
            if (page > totalPages) page = totalPages;

            const slice = filtered.slice((page - 1) * perPage, page * perPage);

            if (slice.length === 0) {
                tbody.innerHTML = '<tr><td colspan="9" class="text-center py-4 text-muted">Nenhuma reserva encontrada com os filtros seleccionados.</td></tr>';
            } else {
                tbody.innerHTML = slice.map((item) => `
                    <tr>
                        <td class="lg-mono fw-semibold">${item.code}</td>
                        <td>
                            <div class="fw-semibold">${item.guest}</div>
                            <div class="lg-mono" style="font-size:0.74rem;color:var(--lg-ink-muted);">${item.doc}</div>
                        </td>
                        <td>${item.roomType}</td>
                        <td class="lg-mono">${item.checkin}</td>
                        <td class="lg-mono">${item.checkout}</td>
                        <td class="lg-mono">${item.nights}</td>
                        <td class="lg-mono fw-semibold">${window.lgFormatKz(item.total)}</td>
                        <td><span class="lg-pill ${pillMap[item.status] || 'lg-pill-slate'}">${item.status}</span></td>
                        <td class="text-end">
                            <button type="button" class="btn btn-secondary btn-sm" data-view-res="${item.code}">Detalhes</button>
                        </td>
                    </tr>
                `).join('');
            }

            countEl.textContent = `A mostrar ${slice.length} de ${filtered.length} reservas (Página ${page} de ${totalPages})`;
            document.getElementById('lg-res-prev').disabled = page <= 1;
            document.getElementById('lg-res-next').disabled = page >= totalPages;

            tbody.querySelectorAll('[data-view-res]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const item = reservations.find((r) => r.code === btn.dataset.viewRes);
                    if (!item) return;
                    window.lgOpenDrawer({
                        title: `Reserva ${item.code}`,
                        subtitle: item.guest,
                        html: `
                            <span class="lg-pill ${pillMap[item.status] || 'lg-pill-slate'} mb-3">${item.status}</span>
                            <dl class="row" style="font-size:0.875rem;">
                                <dt class="col-5 text-muted">Hóspede</dt><dd class="col-7 fw-semibold">${item.guest}</dd>
                                <dt class="col-5 text-muted">Documento</dt><dd class="col-7 lg-mono">${item.doc}</dd>
                                <dt class="col-5 text-muted">Categoria</dt><dd class="col-7">${item.roomType}</dd>
                                <dt class="col-5 text-muted">Período</dt><dd class="col-7 lg-mono">${item.checkin} → ${item.checkout}</dd>
                                <dt class="col-5 text-muted">Noites</dt><dd class="col-7 lg-mono">${item.nights}</dd>
                                <dt class="col-5 text-muted">Método</dt><dd class="col-7">${item.payment}</dd>
                                <dt class="col-5 text-muted">Total</dt><dd class="col-7 lg-mono fw-bold">${window.lgFormatKz(item.total)}</dd>
                            </dl>
                        `
                    });
                });
            });
        };

        document.getElementById('res-search-input').addEventListener('input', (e) => {
            query = e.target.value;
            page = 1;
            render();
        });

        document.querySelectorAll('#res-status-filters [data-status]').forEach((btn) => {
            btn.addEventListener('click', () => {
                activeStatus = btn.dataset.status;
                page = 1;
                document.querySelectorAll('#res-status-filters [data-status]').forEach((b) => b.classList.toggle('is-active', b === btn));
                render();
            });
        });

        document.getElementById('lg-res-prev').addEventListener('click', () => { page--; render(); });
        document.getElementById('lg-res-next').addEventListener('click', () => { page++; render(); });

        document.addEventListener('lg:reservation-created', (event) => {
            const d = event.detail;
            reservations.unshift({
                code: d.code,
                guest: d.guest,
                doc: 'BI/Passaporte registado',
                roomType: d.roomType,
                checkin: d.checkin,
                checkout: d.checkout,
                nights: d.nights,
                total: d.total,
                status: 'Confirmada',
                payment: d.paymentMethod
            });
            page = 1;
            render();
        });

        render();
    });
</script>
@endpush
