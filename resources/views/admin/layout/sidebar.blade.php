@php
    $initialPendingRefundCount = \App\Models\Order::where('status', 'dibatalkan')
        ->where(function ($q) {
            $q->where('refund_status', 'pending')
              ->orWhere(function ($sq) {
                  $sq->whereNotNull('refund_account_number')
                     ->where('refund_account_number', '!=', '')
                     ->where('refund_status', 'none');
              });
        })
        ->count();
@endphp

<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-[280px] -translate-x-full lg:translate-x-0 lg:static lg:flex lg:flex-col bg-admin-sideBg text-white border-r border-white/20 shadow-[4px_0_20px_rgba(147,104,183,0.14)] overflow-hidden shrink-0">

    <!-- Branding Header -->
    <div class="flex items-center justify-between h-[96px] lg:h-[104px] px-6 border-b border-white/20 shrink-0 bg-black/5">
        <a href="/admin/dashboard_finansial" class="flex items-center gap-3.5 min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white rounded-xl">
            <div class="flex items-center justify-center w-11 h-11 bg-white/20 rounded-xl border border-white/30 shrink-0">
                <i class="ph ph-oven text-2xl text-white"></i>
            </div>
            <span class="font-black text-lg tracking-tight text-white truncate">Panel Admin</span>
        </a>
        <button id="btn-close-sidebar" type="button" aria-label="Tutup Sidebar" class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl text-white/85 hover:bg-white/20 hover:text-white focus-visible:outline-none shrink-0">
            <i class="ph ph-x text-2xl"></i>
        </button>
    </div>

    <!-- Navigation Area -->
    <nav class="flex-1 overflow-y-auto hide-scrollbar py-5 px-3.5 space-y-3.5">

        <!-- CORE MENU: DASHBOARD FINANSIAL -->
        <div>
            <a href="/admin/dashboard_finansial" class="flex items-center gap-3.5 px-3.5 min-h-[52px] rounded-2xl font-black text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/dashboard_finansial*') || request()->is('admin/ringkasan_finansial*') || request()->is('admin/riwayat_penjualan*') ? 'bg-admin-sideActive text-white shadow-inner border border-white/30' : 'bg-black/10 text-white/85 hover:bg-white/15 hover:text-white border border-white/10' }}">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
                    <i class="ph ph-chart-line-up text-xl text-white"></i>
                </div>
                <span class="truncate">Dashboard Finansial</span>
            </a>
        </div>

        <!-- MODULE BARU: LAPORAN -->
        <div class="menu-group">
            <button type="button" class="btn-toggle-menu w-full min-h-[44px] flex items-center justify-between px-3.5 py-2.5 rounded-2xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white text-white/90 hover:bg-white/10" aria-expanded="false">
                <span class="text-xs font-black text-admin-accent uppercase tracking-[0.15em] truncate">Laporan</span>
                <i class="ph ph-caret-down text-sm icon-caret shrink-0"></i>
            </button>
            <div class="submenu-container overflow-hidden max-h-0">
                <ul class="mt-1 space-y-1 p-1.5 bg-black/10 rounded-[1.25rem] border border-black/5">
                    <li>
                        <a href="/admin/laporan/penjualan" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/laporan/penjualan*') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-chart-bar text-xl shrink-0"></i>
                            <span class="truncate">Laporan Penjualan</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/laporan/pendapatan" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/laporan/pendapatan*') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-wallet text-xl shrink-0"></i>
                            <span class="truncate">Laporan Pendapatan</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/laporan/piutang" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/laporan/piutang*') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-hand-coins text-xl shrink-0"></i>
                            <span class="truncate">Laporan Piutang</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/laporan/pembatalan-refund" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/laporan/pembatalan-refund*') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-file-x text-xl shrink-0"></i>
                            <span class="truncate">Batal & Refund</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- MODULE: OPERASIONAL -->
        <div class="menu-group">
            <button type="button" class="btn-toggle-menu w-full min-h-[44px] flex items-center justify-between px-3.5 py-2.5 rounded-2xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white text-white/90 hover:bg-white/10" aria-expanded="true">
                <span class="flex items-center gap-2 min-w-0">
                    <span class="text-xs font-black text-admin-accent uppercase tracking-[0.15em] truncate">Operasional</span>
                    <span id="sidebar-operasional-dot" class="{{ $initialPendingRefundCount > 0 ? 'inline-flex' : 'hidden' }} w-2 h-2 rounded-full bg-amber-400 shrink-0"></span>
                </span>
                <i class="ph ph-caret-down text-sm icon-caret rotate-180 shrink-0"></i>
            </button>
            <div class="submenu-container overflow-hidden max-h-[500px]">
                <ul class="mt-1 space-y-1 p-1.5 bg-black/10 rounded-[1.25rem] border border-black/5">
                    <li>
                        <a href="/admin/pantauan_dapur" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/pantauan_dapur') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-cooking-pot text-xl shrink-0"></i>
                            <span class="truncate">Pantauan Dapur</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/daftar_transaksi" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/daftar_transaksi') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-clipboard-text text-xl shrink-0"></i>
                            <span class="truncate">Daftar Transaksi</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/kelola_pengiriman" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/kelola_pengiriman') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-package text-xl shrink-0"></i>
                            <span class="truncate">Kelola Pengiriman</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/refund_pembatalan" class="flex items-center justify-between gap-2 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/refund_pembatalan*') || request()->is('admin/pembatalan_refund*') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <span class="flex items-center gap-3.5 min-w-0">
                                <i class="ph ph-arrow-u-up-left text-xl shrink-0"></i>
                                <span class="truncate">Batal & Refund</span>
                            </span>
                            <span id="sidebar-refund-badge"
                                  title="{{ $initialPendingRefundCount }} pesanan menunggu pengembalian dana"
                                  class="{{ $initialPendingRefundCount > 0 ? 'inline-flex' : 'hidden' }} items-center justify-center min-w-[22px] h-5 px-1.5 rounded-full text-[11px] font-black bg-amber-400 text-slate-900 shrink-0">
                                {{ $initialPendingRefundCount }}
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- MODULE: PRODUK & RESEP -->
        <div class="menu-group">
            <button type="button" class="btn-toggle-menu w-full min-h-[44px] flex items-center justify-between px-3.5 py-2.5 rounded-2xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white text-white/90 hover:bg-white/10" aria-expanded="false">
                <span class="text-xs font-black text-admin-accent uppercase tracking-[0.15em] truncate">Produk & Resep</span>
                <i class="ph ph-caret-down text-sm icon-caret shrink-0"></i>
            </button>
            <div class="submenu-container overflow-hidden max-h-0">
                <ul class="mt-1 space-y-1 p-1.5 bg-black/10 rounded-[1.25rem] border border-black/5">
                    <li>
                        <a href="/admin/katalog_varian" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/katalog_varian*') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-package text-xl shrink-0"></i>
                            <span class="truncate">Produk & Varian</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/resep_digital" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/resep_digital*') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-book-bookmark text-xl shrink-0"></i>
                            <span class="truncate">Resep Digital</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- MODULE: SISTEM & TOKO -->
        <div class="menu-group">
            <button type="button" class="btn-toggle-menu w-full min-h-[44px] flex items-center justify-between px-3.5 py-2.5 rounded-2xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white text-white/90 hover:bg-white/10" aria-expanded="false">
                <span class="text-xs font-black text-admin-accent uppercase tracking-[0.15em] truncate">Sistem & Toko</span>
                <i class="ph ph-caret-down text-sm icon-caret shrink-0"></i>
            </button>
            <div class="submenu-container overflow-hidden max-h-0">
                <ul class="mt-1 space-y-1 p-1.5 bg-black/10 rounded-[1.25rem] border border-black/5">
                    <li>
                        <a href="/admin/profil_perusahaan" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/profil_perusahaan') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-storefront text-xl shrink-0"></i>
                            <span class="truncate">Profil Perusahaan</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/operasional_libur" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/operasional_libur') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-calendar-check text-xl shrink-0"></i>
                            <span class="truncate">Operasional & Libur</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- MODULE: WHATSAPP BOT -->
        <div class="menu-group">
            <button type="button" class="btn-toggle-menu w-full min-h-[44px] flex items-center justify-between px-3.5 py-2.5 rounded-2xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white text-white/90 hover:bg-white/10" aria-expanded="false">
                <span class="text-xs font-black text-admin-accent uppercase tracking-[0.15em] truncate">WhatsApp Bot</span>
                <i class="ph ph-caret-down text-sm icon-caret shrink-0"></i>
            </button>
            <div class="submenu-container overflow-hidden max-h-0">
                <ul class="mt-1 space-y-1 p-1.5 bg-black/10 rounded-[1.25rem] border border-black/5">
                    <li>
                        <a href="/admin/template_pesan" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/template_pesan') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-chat-centered-text text-xl shrink-0"></i>
                            <span class="truncate">Template Pesan</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- MODULE: KELOLA AKUN -->
        <div class="menu-group pb-4">
            <button type="button" class="btn-toggle-menu w-full min-h-[44px] flex items-center justify-between px-3.5 py-2.5 rounded-2xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white text-white/90 hover:bg-white/10" aria-expanded="false">
                <span class="text-xs font-black text-admin-accent uppercase tracking-[0.15em] truncate">Kelola Akun</span>
                <i class="ph ph-caret-down text-sm icon-caret shrink-0"></i>
            </button>
            <div class="submenu-container overflow-hidden max-h-0">
                <ul class="mt-1 space-y-1 p-1.5 bg-black/10 rounded-[1.25rem] border border-black/5">
                    <li>
                        <a href="/admin/kelola-akses" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/kelola-akses*') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-shield-check text-xl shrink-0"></i>
                            <span class="truncate">Kelola Akses</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/pelanggan" class="flex items-center gap-3.5 px-3 min-h-[46px] rounded-xl font-bold text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->is('admin/pelanggan*') ? 'bg-admin-sideActive text-white border border-white/20' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="ph ph-users text-xl shrink-0"></i>
                            <span class="truncate">Daftar Pelanggan</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

    </nav>
</aside>

<style>
    @media (min-width: 1024px) {
        #sidebar.is-hidden-desktop {
            display: none !important;
        }
    }
</style>

<script>
    (() => {
        let badgeFetchController = null;

        function updateSidebarRefundBadge(count) {
            const parsedCount = Math.max(0, parseInt(count, 10) || 0);
            const badge = document.getElementById('sidebar-refund-badge');
            const dot = document.getElementById('sidebar-operasional-dot');

            if (badge) {
                badge.textContent = String(parsedCount);
                badge.title = `${parsedCount} pesanan menunggu pengembalian dana`;
                badge.classList.toggle('hidden', parsedCount === 0);
                badge.classList.toggle('inline-flex', parsedCount > 0);
            }

            if (dot) {
                dot.classList.toggle('hidden', parsedCount === 0);
                dot.classList.toggle('inline-flex', parsedCount > 0);
            }
        }

        function setGroupExpanded(group, expanded) {
            const btn = group.querySelector('.btn-toggle-menu');
            const container = group.querySelector('.submenu-container');
            const caret = group.querySelector('.icon-caret');
            if (!btn || !container || !caret) return;

            btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            container.style.maxHeight = expanded ? (container.scrollHeight + 'px') : '0px';
            caret.classList.toggle('rotate-180', expanded);
        }

        async function syncRefundCountFromApi() {
            if (badgeFetchController) badgeFetchController.abort();
            badgeFetchController = new AbortController();

            try {
                const res = await fetch('/api/admin/batal-refund/count', {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json' },
                    signal: badgeFetchController.signal
                });
                if (!res.ok) return;
                const json = await res.json();
                if (json.status === 'success' && json.data) {
                    updateSidebarRefundBadge(json.data.pending_count);
                }
            } catch (err) {
                // Silent fail
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const groups = Array.from(document.querySelectorAll('.menu-group'));

            groups.forEach(group => {
                const hasActiveLink = Boolean(group.querySelector('a[class*="bg-admin-sideActive"]'));
                setGroupExpanded(group, hasActiveLink);

                const btn = group.querySelector('.btn-toggle-menu');
                if (!btn) return;

                btn.addEventListener('click', () => {
                    const isExpanded = btn.getAttribute('aria-expanded') === 'true';
                    groups.forEach(other => {
                        if (other !== group) setGroupExpanded(other, false);
                    });
                    setGroupExpanded(group, !isExpanded);
                });
            });

            window.addEventListener('refund:updated', (e) => {
                if (e && e.detail && typeof e.detail.pending_count !== 'undefined') {
                    updateSidebarRefundBadge(e.detail.pending_count);
                }
            });

            syncRefundCountFromApi();
        }, { once: true });

        window.addEventListener('pagehide', () => {
            if (badgeFetchController) badgeFetchController.abort();
        }, { once: true });
    })();
</script>
