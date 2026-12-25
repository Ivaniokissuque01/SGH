(() => {
    'use strict';

    const formatKz = (amount) => {
        const value = Math.round(Number(amount) || 0);
        return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' Kz';
    };

    const showToast = (message) => {
        const toast = document.getElementById('lg-toast');
        if (!toast) {
            return;
        }
        toast.textContent = message;
        toast.classList.add('is-visible');
        clearTimeout(window.__lgToastTimer);
        window.__lgToastTimer = setTimeout(() => {
            toast.classList.remove('is-visible');
        }, 3200);
    };

    window.lgFormatKz = formatKz;
    window.lgShowToast = showToast;

    document.addEventListener('DOMContentLoaded', () => {
        /* 1. Collapsible Desktop Sidebar + Mobile Drawer */
        const sidebar = document.getElementById('lg-sidebar');
        const sidebarBackdrop = document.getElementById('lg-sidebar-backdrop');
        const collapseBtn = document.getElementById('lg-sidebar-collapse');
        const mobileMenuBtn = document.getElementById('lg-mobile-menu-btn');

        if (localStorage.getItem('lg_sidebar_collapsed') === '1' && window.innerWidth >= 992) {
            document.body.classList.add('lg-sidebar-collapsed');
        }

        collapseBtn?.addEventListener('click', () => {
            document.body.classList.toggle('lg-sidebar-collapsed');
            localStorage.setItem(
                'lg_sidebar_collapsed',
                document.body.classList.contains('lg-sidebar-collapsed') ? '1' : '0'
            );
        });

        const closeMobileMenu = () => {
            sidebar?.classList.remove('is-mobile-open');
            sidebarBackdrop?.classList.remove('is-open');
        };

        mobileMenuBtn?.addEventListener('click', () => {
            sidebar?.classList.toggle('is-mobile-open');
            sidebarBackdrop?.classList.toggle('is-open');
        });

        sidebarBackdrop?.addEventListener('click', closeMobileMenu);

        /* 2. Global Overlay Helper */
        const overlay = document.getElementById('lg-overlay');
        const cmdDialog = document.getElementById('lg-cmd-dialog');
        const reservationModal = document.getElementById('lg-reservation-modal');
        const drawer = document.getElementById('lg-drawer');

        const closeAllModals = () => {
            overlay?.classList.remove('is-open');
            cmdDialog?.classList.remove('is-open');
            reservationModal?.classList.remove('is-open');
            drawer?.classList.remove('is-open');
        };

        overlay?.addEventListener('click', closeAllModals);

        document.querySelectorAll('[data-lg-close]').forEach((btn) => {
            btn.addEventListener('click', closeAllModals);
        });

        /* 3. Command Palette (Ctrl+K) */
        const cmdInput = document.getElementById('lg-cmd-input');
        const cmdResults = document.getElementById('lg-cmd-results');
        const cmdItems = Array.isArray(window.lgCommandItems) ? window.lgCommandItems : [];
        let selectedIndex = 0;

        const renderCommandItems = (query = '') => {
            if (!cmdResults) {
                return;
            }
            const normalized = query.trim().toLowerCase();
            const filtered = cmdItems.filter((item) => {
                if (!normalized) {
                    return true;
                }
                return (
                    item.title.toLowerCase().includes(normalized) ||
                    item.subtitle.toLowerCase().includes(normalized) ||
                    item.category.toLowerCase().includes(normalized)
                );
            });

            selectedIndex = 0;

            if (filtered.length === 0) {
                cmdResults.innerHTML =
                    '<div class="p-4 text-center text-muted" style="font-size:0.85rem;">Nenhum resultado encontrado para "' +
                    query.replace(/</g, '&lt;') +
                    '".</div>';
                return;
            }

            cmdResults.innerHTML = filtered
                .map(
                    (item, idx) => `
                    <a href="${item.url}" class="lg-cmd-item ${idx === 0 ? 'is-selected' : ''}" data-cmd-idx="${idx}">
                        <div>
                            <div style="font-weight:600;">${item.title}</div>
                            <div style="font-size:0.75rem;color:#6B7280;">${item.subtitle}</div>
                        </div>
                        <span class="lg-pill lg-pill-slate">${item.category}</span>
                    </a>
                `
                )
                .join('');
        };

        const openCommandPalette = () => {
            closeAllModals();
            overlay?.classList.add('is-open');
            cmdDialog?.classList.add('is-open');
            if (cmdInput) {
                cmdInput.value = '';
                renderCommandItems('');
                setTimeout(() => cmdInput.focus(), 40);
            }
        };

        document.querySelectorAll('[data-lg-open-cmd]').forEach((btn) => {
            btn.addEventListener('click', openCommandPalette);
        });

        cmdInput?.addEventListener('input', (event) => {
            renderCommandItems(event.target.value);
        });

        document.addEventListener('keydown', (event) => {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                if (cmdDialog?.classList.contains('is-open')) {
                    closeAllModals();
                } else {
                    openCommandPalette();
                }
                return;
            }

            if (event.key === 'Escape') {
                closeAllModals();
                closeMobileMenu();
                return;
            }

            if (!cmdDialog?.classList.contains('is-open')) {
                return;
            }

            const links = cmdResults ? Array.from(cmdResults.querySelectorAll('.lg-cmd-item')) : [];
            if (links.length === 0) {
                return;
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();
                selectedIndex = (selectedIndex + 1) % links.length;
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                selectedIndex = (selectedIndex - 1 + links.length) % links.length;
            } else if (event.key === 'Enter') {
                event.preventDefault();
                links[selectedIndex]?.click();
                return;
            } else {
                return;
            }

            links.forEach((el, idx) => el.classList.toggle('is-selected', idx === selectedIndex));
            links[selectedIndex]?.scrollIntoView({ block: 'nearest' });
        });

        /* 4. Frosted "+ Nova Reserva" Modal with Live Kz Calculation */
        const openReservationModal = () => {
            closeAllModals();
            overlay?.classList.add('is-open');
            reservationModal?.classList.add('is-open');
            recalculateReservation();
        };

        document.querySelectorAll('[data-lg-open-reservation]').forEach((btn) => {
            btn.addEventListener('click', openReservationModal);
        });

        const resCheckin = document.getElementById('lg-res-checkin');
        const resCheckout = document.getElementById('lg-res-checkout');
        const resRoomType = document.getElementById('lg-res-room-type');
        const resServiceChecks = document.querySelectorAll('.lg-res-service-check');
        const resNightsOut = document.getElementById('lg-res-nights');
        const resTotalOut = document.getElementById('lg-res-total');
        const resForm = document.getElementById('lg-reservation-form');

        const recalculateReservation = () => {
            if (!resCheckin || !resCheckout || !resRoomType || !resNightsOut || !resTotalOut) {
                return { nights: 1, total: 0 };
            }

            const start = new Date(resCheckin.value);
            const end = new Date(resCheckout.value);
            let nights = Math.round((end - start) / (1000 * 60 * 60 * 24));
            if (!Number.isFinite(nights) || nights < 1) {
                nights = 1;
            }

            const selectedOption = resRoomType.options[resRoomType.selectedIndex];
            const rate = Number(selectedOption?.dataset.rate || 0);

            let servicesTotal = 0;
            resServiceChecks.forEach((checkbox) => {
                if (checkbox.checked) {
                    servicesTotal += Number(checkbox.dataset.price || 0);
                }
            });

            const total = nights * rate + servicesTotal;
            resNightsOut.textContent = nights === 1 ? '1 noite' : `${nights} noites`;
            resTotalOut.textContent = formatKz(total);

            return { nights, total, rate, roomLabel: selectedOption?.textContent?.split('—')[0]?.trim() || 'Quarto' };
        };

        [resCheckin, resCheckout, resRoomType].forEach((el) => {
            el?.addEventListener('change', recalculateReservation);
        });
        resServiceChecks.forEach((checkbox) => {
            checkbox.addEventListener('change', recalculateReservation);
        });

        resForm?.addEventListener('submit', (event) => {
            event.preventDefault();
            const guestName = document.getElementById('lg-res-guest')?.value?.trim() || 'Hóspede';
            const paymentMethod = document.getElementById('lg-res-payment')?.value || 'Multicaixa Express';
            const calc = recalculateReservation();
            const code = 'MRD-' + Math.floor(1000 + Math.random() * 9000);

            const customEvent = new CustomEvent('lg:reservation-created', {
                detail: {
                    code,
                    guest: guestName,
                    roomType: calc.roomLabel,
                    checkin: resCheckin?.value,
                    checkout: resCheckout?.value,
                    nights: calc.nights,
                    paymentMethod,
                    total: calc.total,
                },
            });
            document.dispatchEvent(customEvent);

            closeAllModals();
            resForm.reset();
            showToast(`Reserva ${code} criada para ${guestName} (${formatKz(calc.total)}).`);
        });

        /* 5. Right-Hand Glass Slide-Over Drawer Helper */
        window.lgOpenDrawer = ({ title, subtitle, html }) => {
            closeAllModals();
            const titleEl = document.getElementById('lg-drawer-title');
            const subEl = document.getElementById('lg-drawer-subtitle');
            const bodyEl = document.getElementById('lg-drawer-body');
            if (titleEl) titleEl.textContent = title || 'Detalhes';
            if (subEl) subEl.textContent = subtitle || '';
            if (bodyEl) bodyEl.innerHTML = html || '';
            overlay?.classList.add('is-open');
            drawer?.classList.add('is-open');
        };

        /* 6. Tab Switchers with Brief Frosted Skeleton Shimmer */
        document.querySelectorAll('[data-lg-tab-group]').forEach((group) => {
            const buttons = group.querySelectorAll('[data-lg-tab-target]');
            const containerSelector = group.getAttribute('data-lg-tab-group');
            const container = containerSelector ? document.querySelector(containerSelector) : null;
            const shimmer = container?.querySelector('.lg-skeleton-overlay');

            buttons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const targetId = btn.getAttribute('data-lg-tab-target');
                    buttons.forEach((b) => b.classList.toggle('is-active', b === btn));

                    const activatePanel = () => {
                        container?.querySelectorAll('[data-lg-tab-panel]').forEach((panel) => {
                            panel.classList.toggle('d-none', panel.getAttribute('data-lg-tab-panel') !== targetId);
                        });
                    };

                    if (shimmer && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        shimmer.classList.add('is-loading');
                        setTimeout(() => {
                            activatePanel();
                            shimmer.classList.remove('is-loading');
                        }, 220);
                    } else {
                        activatePanel();
                    }
                });
            });
        });
    });
})();
