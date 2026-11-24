@extends('admin.admin_master')

@section('title', 'Dashboard Finansial - Admin Raya Kitchen')
@section('header_title', 'Dashboard Finansial')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
:root {
    --clay-bg-60: #F5F2F8;
    --clay-surface-30: #FFFFFF;
    --clay-surface-lilac: #F9F6FC;
    --clay-accent-10: #9368B7;
    --clay-accent-hover: #7E54A3;
    --clay-border: #E8DEF5;
    --clay-text-main: #2D2A32;
    --clay-text-muted: #6E6A75;

    --clay-emerald-main: #059669;
    --clay-amber-main: #D97706;
    --clay-rose-main: #E11D48;

    --clay-shadow-card:
        inset 0 -5px 8px rgba(147, 104, 183, 0.1),
        inset 0 5px 8px rgba(255, 255, 255, 0.98),
        0 12px 26px -6px rgba(147, 104, 183, 0.12);

    --clay-shadow-vault-emerald:
        inset 0 -6px 10px rgba(5, 150, 105, 0.11),
        inset 0 6px 10px rgba(255, 255, 255, 1),
        0 14px 30px -8px rgba(5, 150, 105, 0.14);

    --clay-shadow-vault-amber:
        inset 0 -6px 10px rgba(217, 119, 6, 0.11),
        inset 0 6px 10px rgba(255, 255, 255, 1),
        0 14px 30px -8px rgba(217, 119, 6, 0.14);

    --clay-shadow-well:
        inset 0 3px 6px rgba(147, 104, 183, 0.16),
        inset 0 -2px 4px rgba(255, 255, 255, 0.95);

    --clay-shadow-btn:
        inset 0 -3px 5px rgba(0, 0, 0, 0.16),
        inset 0 3px 5px rgba(255, 255, 255, 0.38),
        0 6px 14px rgba(147, 104, 183, 0.28);

    --clay-shadow-btn-emerald:
        inset 0 -3px 5px rgba(6, 95, 70, 0.2),
        inset 0 3px 5px rgba(255, 255, 255, 0.4),
        0 6px 14px rgba(5, 150, 105, 0.24);

    --clay-shadow-btn-amber:
        inset 0 -3px 5px rgba(146, 64, 14, 0.2),
        inset 0 3px 5px rgba(255, 255, 255, 0.45),
        0 6px 14px rgba(217, 119, 6, 0.24);

    --clay-radius-lg: clamp(1.5rem, 2vw, 2rem);
    --clay-radius-md: clamp(1rem, 1.4vw, 1.35rem);
}

.fluid-h2 { font-size: clamp(1.125rem, 1.1vw + 0.85rem, 1.45rem); line-height: 1.25; }
.fluid-stat-lg { font-size: clamp(1.65rem, 2.2vw + 1rem, 2.45rem); line-height: 1.12; font-variant-numeric: tabular-nums; }
.fluid-stat-md { font-size: clamp(1.35rem, 1.5vw + 0.85rem, 1.85rem); line-height: 1.18; font-variant-numeric: tabular-nums; }
.num-tabular { font-variant-numeric: tabular-nums; }

.clay-card {
    background-color: var(--clay-surface-30);
    border: 2px solid #FFFFFF;
    border-radius: var(--clay-radius-lg);
    box-shadow: var(--clay-shadow-card);
}

.clay-vault-emerald {
    background: linear-gradient(145deg, #FFFFFF 0%, #F3FAF7 100%);
    border: 2px solid #FFFFFF;
    border-radius: var(--clay-radius-lg);
    box-shadow: var(--clay-shadow-vault-emerald);
}

.clay-vault-amber {
    background: linear-gradient(145deg, #FFFFFF 0%, #FDF9F0 100%);
    border: 2px solid #FFFFFF;
    border-radius: var(--clay-radius-lg);
    box-shadow: var(--clay-shadow-vault-amber);
}

.clay-well {
    background-color: var(--clay-bg-60);
    border: 1.5px solid #FFFFFF;
    border-radius: var(--clay-radius-md);
    box-shadow: var(--clay-shadow-well);
}

.clay-icon-squircle {
    border: 2px solid #FFFFFF;
    border-radius: 1.15rem;
    box-shadow:
        inset 0 -3px 5px rgba(0, 0, 0, 0.06),
        inset 0 3px 5px rgba(255, 255, 255, 0.9),
        0 6px 12px rgba(147, 104, 183, 0.12);
}

.clay-badge-pill {
    border: 1.5px solid #FFFFFF;
    box-shadow:
        inset 0 -2px 3px rgba(0, 0, 0, 0.05),
        inset 0 2px 3px rgba(255, 255, 255, 0.9),
        0 3px 8px rgba(0, 0, 0, 0.04);
}

.clay-btn-primary {
    background-color: var(--clay-accent-10);
    color: #FFFFFF;
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow: var(--clay-shadow-btn);
}
.clay-btn-primary:hover:not(:disabled) {
    background-color: var(--clay-accent-hover);
}

.clay-btn-emerald {
    background-color: var(--clay-emerald-main);
    color: #FFFFFF;
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow: var(--clay-shadow-btn-emerald);
}
.clay-btn-emerald:hover:not(:disabled) {
    background-color: #047857;
}

.clay-btn-amber {
    background-color: var(--clay-amber-main);
    color: #FFFFFF;
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow: var(--clay-shadow-btn-amber);
}
.clay-btn-amber:hover:not(:disabled) {
    background-color: #B45309;
}

.ux-interactive {
    min-height: 40px;
}
.ux-interactive:focus-visible {
    outline: 3px solid var(--clay-accent-10);
    outline-offset: 2px;
}
.ux-interactive:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}

.flatpickr-calendar {
    font-family: inherit;
    box-shadow: 0 16px 32px -8px rgba(147, 104, 183, 0.25);
    border: 2px solid #FFFFFF;
    border-radius: 1.5rem;
}
.flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange, .flatpickr-day.inRange {
    background: var(--clay-accent-10) !important;
    border-color: var(--clay-accent-10) !important;
    color: #FFFFFF !important;
}

@media print {
    #sidebar, header, .no-print { display: none !important; }
    #main-content { overflow: visible !important; height: auto !important; }
    body { overflow: visible !important; background: #FFFFFF !important; }
    .clay-card, .clay-vault-emerald, .clay-vault-amber { box-shadow: none !important; border: 1px solid #CBD5E1 !important; }
}
</style>
@endsection

@section('content')

    <!-- TOAST NOTIFICATION -->
    <div id="ux-toast" role="status" aria-live="polite" class="fixed bottom-6 right-6 z-[200] hidden items-center gap-3 px-5 py-3.5 clay-card border-2 border-white shadow-2xl no-print">
        <div id="ux-toast-icon" class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
            <i class="ph ph-check-circle text-xl"></i>
        </div>
        <div>
            <p id="ux-toast-title" class="text-xs font-black text-admin-textMain">Berhasil</p>
            <p id="ux-toast-msg" class="text-[11px] font-bold text-admin-textMuted">Data berhasil diperbarui.</p>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- LAPIS 1: FILTER UNIVERSAL & CONTROL COCKPIT                           -->
    <!-- ===================================================================== -->
    <section aria-label="Filter Universal Dashboard" class="clay-card p-5 lg:p-6 mb-7 no-print">
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-5">

            <!-- Kiri: Identitas Panel & Indikator Periode Aktif -->
            <div class="flex items-start sm:items-center gap-4">
                <div class="w-12 h-12 rounded-2xl clay-btn-primary flex items-center justify-center shrink-0">
                    <i class="ph ph-sliders-horizontal text-2xl"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-lg bg-admin-navBg text-admin-sideBg text-[10px] font-black uppercase tracking-wider">Filter Universal</span>
                        <span class="text-xs font-bold text-admin-textMuted">Rentang Aktif:</span>
                        <span id="active-period-badge" class="text-xs font-black text-admin-sideBg bg-purple-50 px-2.5 py-0.5 rounded-lg border border-purple-200">Memuat...</span>
                        <span id="active-channel-badge" class="text-xs font-black text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-lg border border-emerald-200">Semua Channel</span>
                    </div>
                    <h2 class="fluid-h2 font-black text-admin-textMain mt-1">Pusat Kendali Arus Kas & Piutang</h2>
                </div>
            </div>

            <!-- Kanan: Preset Tanggal, Kalender Bebas, Channel & Cetak -->
            <div class="flex flex-wrap items-center gap-3">
                <div class="clay-well p-1 flex items-center gap-1" role="group" aria-label="Preset Rentang Tanggal">
                    <button type="button" data-preset="7d" class="preset-date-btn ux-interactive px-3.5 py-2 rounded-xl text-xs font-black bg-white text-admin-sideBg shadow-sm">7 Hari</button>
                    <button type="button" data-preset="30d" class="preset-date-btn ux-interactive px-3.5 py-2 rounded-xl text-xs font-black text-admin-textMuted hover:text-admin-textMain">30 Hari</button>
                    <button type="button" data-preset="month" class="preset-date-btn ux-interactive px-3.5 py-2 rounded-xl text-xs font-black text-admin-textMuted hover:text-admin-textMain">Bulan Ini</button>
                    <button type="button" data-preset="year" class="preset-date-btn ux-interactive px-3.5 py-2 rounded-xl text-xs font-black text-admin-textMuted hover:text-admin-textMain">Tahun Ini</button>
                </div>

                <div class="relative min-w-[245px] flex-1 sm:flex-none" id="wrapper-custom-date">
                    <i class="ph ph-calendar-blank absolute left-4 top-1/2 -translate-y-1/2 text-lg text-admin-sideBg pointer-events-none"></i>
                    <input type="text" id="universal-date-range" aria-label="Pilih Rentang Tanggal Bebas" placeholder="Pilih Rentang Tanggal" class="ux-interactive w-full pl-11 pr-4 py-2.5 clay-well text-admin-textMain text-xs sm:text-sm font-black cursor-pointer focus:outline-none" readonly>
                </div>

                <div class="clay-well p-1 flex items-center gap-1" role="group" aria-label="Filter Sumber Pesanan">
                    <button type="button" data-source="all" class="source-filter-btn ux-interactive px-3 py-2 rounded-xl text-xs font-black bg-white text-admin-sideBg shadow-sm flex items-center gap-1.5">
                        <i class="ph ph-stack text-sm"></i>
                        <span>Semua</span>
                    </button>
                    <button type="button" data-source="web" class="source-filter-btn ux-interactive px-3 py-2 rounded-xl text-xs font-black text-admin-textMuted hover:text-admin-textMain flex items-center gap-1.5">
                        <i class="ph ph-globe text-sm"></i>
                        <span>Web</span>
                    </button>
                    <button type="button" data-source="whatsapp" class="source-filter-btn ux-interactive px-3 py-2 rounded-xl text-xs font-black text-admin-textMuted hover:text-admin-textMain flex items-center gap-1.5">
                        <i class="ph ph-whatsapp-logo text-sm"></i>
                        <span>WA Bot</span>
                    </button>
                </div>

                <button type="button" id="btn-print-report" class="ux-interactive clay-btn-primary px-4 py-2.5 rounded-2xl font-black text-xs sm:text-sm inline-flex items-center gap-2">
                    <i class="ph ph-printer text-lg"></i>
                    <span>Cetak PDF</span>
                </button>
            </div>
        </div>
    </section>

    <!-- ===================================================================== -->
    <!-- LAPIS 2A: AKUMULASI SEMUA LINI MASA (TACTILE CLAY VAULT CARDS)        -->
    <!-- ===================================================================== -->
    <div class="mb-3.5 flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-xl clay-well flex items-center justify-center text-admin-sideBg">
                <i class="ph ph-infinity text-base"></i>
            </span>
            <div>
                <h3 class="text-xs font-black uppercase tracking-wider text-admin-textMain">Rekapitulasi Kas & Piutang Sepanjang Waktu</h3>
                <p class="text-[11px] font-bold text-admin-textMuted">Akumulasi permanen sejak awal toko beroperasi (kebal terhadap filter periode di atas)</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        <!-- KARTU 1: ALL-TIME KAS MASUK -->
        <article class="clay-vault-emerald p-6 lg:p-7 flex flex-col justify-between relative overflow-hidden">
            <div class="flex flex-wrap justify-between items-start gap-4 mb-5">
                <div class="flex items-center gap-3.5">
                    <div class="w-13 h-13 p-3 clay-icon-squircle bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                        <i class="ph ph-vault text-2xl"></i>
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-emerald-100/90 text-emerald-800 text-[10px] font-black uppercase tracking-wider border border-white">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            <span>Kas Masuk Terverifikasi</span>
                        </div>
                        <h4 class="text-sm font-black text-admin-textMain mt-1">Total Pendapatan Diterima</h4>
                    </div>
                </div>

                <a href="/admin/laporan/pendapatan" data-report-link="pendapatan" class="ux-interactive clay-btn-emerald px-4 py-2 rounded-2xl text-xs font-black inline-flex items-center gap-2 no-print">
                    <span>Laporan Pendapatan</span>
                    <i class="ph ph-arrow-up-right text-sm"></i>
                </a>
            </div>

            <div class="mb-5">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                    <p class="text-[11px] font-bold text-admin-textMuted">Akumulasi Dana Bersih Masuk (Lunas + DP):</p>
                    <span class="text-xs font-black text-emerald-700 num-tabular" id="alltime-orders-count">0 Order Sukses</span>
                </div>
                <h3 class="fluid-stat-lg font-black text-emerald-700 tracking-tight" id="alltime-revenue-total">Rp 0</h3>

                <div class="mt-3.5">
                    <div class="flex justify-between items-center text-[10px] font-black uppercase tracking-wider text-admin-textMuted mb-1.5">
                        <span id="alltime-rev-lunas-pct">Lunas: 100%</span>
                        <span id="alltime-rev-dp-pct">DP Masuk: 0%</span>
                    </div>
                    <div class="w-full h-2.5 clay-well rounded-full overflow-hidden flex p-0.5 gap-0.5">
                        <div id="bar-alltime-lunas" class="h-full bg-emerald-600 rounded-l-full" style="width: 100%"></div>
                        <div id="bar-alltime-dp" class="h-full bg-teal-400 rounded-r-full" style="width: 0%"></div>
                    </div>
                </div>
            </div>

            <div class="clay-well p-4 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="bg-white/85 p-3 rounded-xl border border-white flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="text-[11px] font-bold text-admin-textMuted">Pesanan Lunas (100%)</span>
                        <i class="ph ph-seal-check text-emerald-600 text-sm"></i>
                    </div>
                    <span class="text-sm sm:text-base font-black text-emerald-700 num-tabular" id="alltime-revenue-lunas">Rp 0</span>
                </div>

                <div class="bg-white/85 p-3 rounded-xl border border-white flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="text-[11px] font-bold text-admin-textMuted">Uang Muka DP (30%)</span>
                        <i class="ph ph-coins text-teal-600 text-sm"></i>
                    </div>
                    <span class="text-sm sm:text-base font-black text-teal-700 num-tabular" id="alltime-revenue-dp">Rp 0</span>
                </div>
            </div>
        </article>

        <!-- KARTU 2: ALL-TIME PIUTANG / TAGIHAN GANTUNG -->
        <article class="clay-vault-amber p-6 lg:p-7 flex flex-col justify-between relative overflow-hidden">
            <div class="flex flex-wrap justify-between items-start gap-4 mb-5">
                <div class="flex items-center gap-3.5">
                    <div class="w-13 h-13 p-3 clay-icon-squircle bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                        <i class="ph ph-hand-coins text-2xl"></i>
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-amber-100/90 text-amber-900 text-[10px] font-black uppercase tracking-wider border border-white">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                            <span>Piutang & Tagihan Aktif</span>
                        </div>
                        <h4 class="text-sm font-black text-admin-textMain mt-1">Total Tagihan Belum Terbayar</h4>
                    </div>
                </div>

                <a href="/admin/laporan/piutang" data-report-link="piutang" class="ux-interactive clay-btn-amber px-4 py-2 rounded-2xl text-xs font-black inline-flex items-center gap-2 no-print">
                    <span>Laporan Piutang</span>
                    <i class="ph ph-arrow-up-right text-sm"></i>
                </a>
            </div>

            <div class="mb-5">
                <p class="text-[11px] font-bold text-admin-textMuted mb-1">Akumulasi Dana Menunggu Pelunasan Pelanggan:</p>
                <h3 class="fluid-stat-lg font-black text-amber-700 tracking-tight" id="alltime-unpaid-total">Rp 0</h3>

                <div class="mt-3.5">
                    <div class="flex justify-between items-center text-[10px] font-black uppercase tracking-wider text-admin-textMuted mb-1.5">
                        <span id="alltime-unp-dp-pct">Sisa DP (70%): 100%</span>
                        <span id="alltime-unp-full-pct">Unpaid: 0%</span>
                    </div>
                    <div class="w-full h-2.5 clay-well rounded-full overflow-hidden flex p-0.5 gap-0.5">
                        <div id="bar-alltime-unp-dp" class="h-full bg-amber-500 rounded-l-full" style="width: 100%"></div>
                        <div id="bar-alltime-unp-full" class="h-full bg-rose-500 rounded-r-full" style="width: 0%"></div>
                    </div>
                </div>
            </div>

            <div class="clay-well p-4 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="bg-white/85 p-3 rounded-xl border border-white flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="text-[11px] font-bold text-admin-textMuted">Sisa Pelunasan DP (70%)</span>
                        <i class="ph ph-split-horizontal text-amber-600 text-sm"></i>
                    </div>
                    <span class="text-sm sm:text-base font-black text-amber-700 num-tabular" id="alltime-unpaid-dp">Rp 0</span>
                </div>

                <div class="bg-white/85 p-3 rounded-xl border border-white flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="text-[11px] font-bold text-admin-textMuted">Belum Bayar (Unpaid)</span>
                        <i class="ph ph-warning-circle text-rose-600 text-sm"></i>
                    </div>
                    <span class="text-sm sm:text-base font-black text-rose-600 num-tabular" id="alltime-unpaid-full">Rp 0</span>
                </div>
            </div>
        </article>

    </div>

    <!-- ===================================================================== -->
    <!-- LAPIS 2B: METRIK BERDASARKAN FILTER TANGGAL & CHANNEL                 -->
    <!-- ===================================================================== -->
    <div class="mb-3.5 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-xl clay-well flex items-center justify-center text-emerald-600">
                <i class="ph ph-funnel text-base"></i>
            </span>
            <div>
                <h3 class="text-xs font-black uppercase tracking-wider text-admin-textMain">Performa Periode & Channel Terpilih</h3>
                <p class="text-[11px] font-bold text-admin-textMuted">Metrik di bawah otomatis beradaptasi dengan rentang waktu pada Filter Universal</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Card 1: Kas Masuk Terfilter -->
        <div class="clay-card p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 clay-icon-squircle bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i class="ph ph-wallet text-2xl"></i>
                </div>
                <span id="filtered-rev-growth" class="clay-badge-pill px-3 py-1 rounded-xl text-xs font-black bg-emerald-50 text-emerald-700 num-tabular">+0%</span>
            </div>
            <div>
                <p class="text-[11px] font-black text-admin-textMuted uppercase tracking-wider mb-1">Kas Masuk (Sesuai Filter)</p>
                <h3 class="fluid-stat-md font-black text-admin-textMain tracking-tight mb-3" id="filtered-revenue-total">Rp 0</h3>
                <div class="clay-well p-3 flex justify-between text-xs font-bold text-admin-textMuted mb-3">
                    <span>Lunas: <strong class="text-admin-sideBg num-tabular" id="filtered-revenue-lunas">Rp 0</strong></span>
                    <span>DP 30%: <strong class="text-teal-600 num-tabular" id="filtered-revenue-dp">Rp 0</strong></span>
                </div>
                <a href="/admin/laporan/pendapatan" data-report-link="pendapatan" class="inline-flex items-center gap-1 text-xs font-black text-emerald-700 hover:underline no-print">
                    <span>Buka rincian kas masuk</span>
                    <i class="ph ph-arrow-right text-sm"></i>
                </a>
            </div>
        </div>

        <!-- Card 2: Tagihan Belum Terbayar Terfilter -->
        <div class="clay-card p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 clay-icon-squircle bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="ph ph-clock-countdown text-2xl"></i>
                </div>
                <span id="filtered-unpaid-growth" class="clay-badge-pill px-3 py-1 rounded-xl text-xs font-black bg-amber-50 text-amber-700 num-tabular">0%</span>
            </div>
            <div>
                <p class="text-[11px] font-black text-admin-textMuted uppercase tracking-wider mb-1">Tagihan Gantung (Sesuai Filter)</p>
                <h3 class="fluid-stat-md font-black text-amber-600 tracking-tight mb-3" id="filtered-unpaid-total">Rp 0</h3>
                <div class="clay-well p-3 flex justify-between text-xs font-bold text-admin-textMuted mb-3">
                    <span>Sisa DP: <strong class="text-orange-600 num-tabular" id="filtered-unpaid-dp">Rp 0</strong></span>
                    <span>Unpaid: <strong class="text-rose-600 num-tabular" id="filtered-unpaid-full">Rp 0</strong></span>
                </div>
                <a href="/admin/laporan/piutang" data-report-link="piutang" class="inline-flex items-center gap-1 text-xs font-black text-amber-700 hover:underline no-print">
                    <span>Lihat daftar piutang</span>
                    <i class="ph ph-arrow-right text-sm"></i>
                </a>
            </div>
        </div>

        <!-- Card 3: Volume Transaksi & Pembatalan -->
        <div class="clay-card p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 clay-icon-squircle bg-purple-50 text-admin-sideBg flex items-center justify-center">
                    <i class="ph ph-receipt text-2xl"></i>
                </div>
                <a href="/admin/laporan/pembatalan-refund" data-report-link="pembatalan-refund" class="clay-badge-pill px-3 py-1 rounded-xl text-xs font-black bg-rose-50 hover:bg-rose-100 text-rose-600 num-tabular" id="filtered-cancelled-badge">0 Dibatalkan</a>
            </div>
            <div>
                <p class="text-[11px] font-black text-admin-textMuted uppercase tracking-wider mb-1">Transaksi Sukses (Sesuai Filter)</p>
                <h3 class="fluid-stat-md font-black text-admin-textMain tracking-tight mb-3" id="filtered-success-orders">0 Order</h3>
                <div class="clay-well p-3 flex justify-between text-xs font-bold text-admin-textMuted mb-3">
                    <span>Rata-rata: <strong class="text-admin-sideBg num-tabular" id="filtered-aov">Rp 0</strong></span>
                    <span>Unpaid: <strong class="text-rose-600 num-tabular" id="filtered-unpaid-count">0 Order</strong></span>
                </div>
                <a href="/admin/laporan/pembatalan-refund" data-report-link="pembatalan-refund" class="inline-flex items-center gap-1 text-xs font-black text-rose-600 hover:underline no-print">
                    <span>Audit laporan batal & refund</span>
                    <i class="ph ph-arrow-right text-sm"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- LAPIS 3: DUA GRAFIK RINCIAN KOMPONEN (MENGIKUTI FILTER UNIVERSAL)     -->
    <!-- ===================================================================== -->
    <section aria-label="Grafik Kas Masuk dan Tagihan" class="clay-card p-6 lg:p-7 mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 mb-6 border-b border-admin-border">
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 clay-icon-squircle bg-purple-50 text-admin-sideBg flex items-center justify-center shrink-0 mt-0.5">
                    <i class="ph ph-chart-line-up text-xl"></i>
                </div>
                <div>
                    <h2 class="fluid-h2 font-black text-admin-textMain">Grafik Rincian Kas Masuk vs Tagihan Belum Dibayar</h2>
                    <p class="text-xs font-bold text-admin-textMuted mt-0.5">
                        Tren arus kas dan piutang berdasarkan rentang waktu serta channel yang aktif.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 self-start lg:self-auto no-print">
                <span class="text-[11px] font-black text-admin-textMuted uppercase tracking-wider hidden sm:inline">Kelompokkan:</span>
                <div class="clay-well p-1 flex items-center gap-1" role="group" aria-label="Kelompok Waktu Grafik">
                    <button type="button" data-granularity="daily" class="granularity-btn ux-interactive px-3.5 py-2 rounded-xl text-xs font-black bg-admin-sideBg text-white shadow-sm">Per Hari</button>
                    <button type="button" data-granularity="weekly" class="granularity-btn ux-interactive px-3.5 py-2 rounded-xl text-xs font-black text-admin-textMuted hover:text-admin-textMain">Per Minggu</button>
                    <button type="button" data-granularity="monthly" class="granularity-btn ux-interactive px-3.5 py-2 rounded-xl text-xs font-black text-admin-textMuted hover:text-admin-textMain">Per Bulan</button>
                    <button type="button" data-granularity="yearly" class="granularity-btn ux-interactive px-3.5 py-2 rounded-xl text-xs font-black text-admin-textMuted hover:text-admin-textMain">Per Tahun</button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-7">
            <!-- GRAFIK 1: RINCIAN UANG MASUK -->
            <div class="clay-well p-5 flex flex-col justify-between">
                <div class="flex justify-between items-start gap-4 mb-4">
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase tracking-wider">
                            <i class="ph ph-arrow-down-left text-xs"></i> Grafik 1: Uang Sudah Masuk
                        </div>
                        <h3 class="text-base font-black text-admin-textMain mt-1">Rincian Pendapatan Diterima</h3>
                        <p class="text-[11px] font-bold text-admin-textMuted">Total Kas Masuk = Pembayaran Lunas 100% + Uang DP 30% Masuk</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="text-[10px] font-black uppercase text-admin-textMuted block">Total di Grafik</span>
                        <span class="text-sm font-black text-emerald-600 num-tabular" id="chart-rev-sum">Rp 0</span>
                    </div>
                </div>

                <div class="w-full h-[290px] relative bg-white rounded-2xl p-3 border border-white shadow-sm">
                    <canvas id="revenueChartCanvas"></canvas>
                </div>
            </div>

            <!-- GRAFIK 2: RINCIAN TAGIHAN GANTUNG / PIUTANG -->
            <div class="clay-well p-5 flex flex-col justify-between">
                <div class="flex justify-between items-start gap-4 mb-4">
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-amber-100 text-amber-800 text-[10px] font-black uppercase tracking-wider">
                            <i class="ph ph-hourglass-high text-xs"></i> Grafik 2: Uang Belum Masuk
                        </div>
                        <h3 class="text-base font-black text-admin-textMain mt-1">Rincian Tagihan & Piutang Pelanggan</h3>
                        <p class="text-[11px] font-bold text-admin-textMuted">Total Tagihan = Sisa Pelunasan DP 70% + Pesanan Belum Bayar (Unpaid)</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="text-[10px] font-black uppercase text-admin-textMuted block">Total di Grafik</span>
                        <span class="text-sm font-black text-amber-600 num-tabular" id="chart-unpaid-sum">Rp 0</span>
                    </div>
                </div>

                <div class="w-full h-[290px] relative bg-white rounded-2xl p-3 border border-white shadow-sm">
                    <canvas id="unpaidChartCanvas"></canvas>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================================== -->
    <!-- LAPIS 4: TOP 5 PRODUK (DIAGRAM BATANG) & KOMPOSISI CHANNEL            -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-4">
        <!-- Diagram Batang Top 5 Varian Produk -->
        <div class="lg:col-span-2 clay-card p-6 lg:p-7 flex flex-col justify-between">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 clay-icon-squircle bg-purple-50 text-admin-sideBg flex items-center justify-center shrink-0">
                        <i class="ph ph-trophy text-xl"></i>
                    </div>
                    <div>
                        <h3 id="top-products-title" class="text-base font-black text-admin-textMain">5 Varian Produk Omzet Terbesar</h3>
                        <p id="top-products-subtitle" class="text-xs font-bold text-admin-textMuted">Diagram batang omzet dari pesanan sukses (Lunas & DP) pada periode & channel terpilih.</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 no-print">
                    <!-- Switch Mode: Omzet vs Qty Terlaris -->
                    <div class="clay-well p-1 flex items-center gap-1" role="group" aria-label="Mode Grafik Produk Teratas">
                        <button type="button" data-top-mode="revenue" class="top-prod-mode-btn ux-interactive px-3 py-1.5 rounded-xl text-xs font-black bg-admin-sideBg text-white shadow-sm">
                            Omzet (Rp)
                        </button>
                        <button type="button" data-top-mode="qty" class="top-prod-mode-btn ux-interactive px-3 py-1.5 rounded-xl text-xs font-black text-admin-textMuted hover:text-admin-textMain">
                            Terlaris (Qty)
                        </button>
                    </div>

                    <a href="/admin/laporan/penjualan" data-report-link="penjualan" class="ux-interactive px-3.5 py-2 rounded-xl bg-admin-bg hover:bg-admin-sideBg text-admin-sideBg hover:text-white border border-purple-200 font-black text-xs inline-flex items-center gap-1.5 shrink-0">
                        <span>Laporan Penjualan</span>
                        <i class="ph ph-arrow-up-right text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Canvas Diagram Batang -->
            <div id="top-products-chart-wrapper" class="clay-well p-4">
                <div class="w-full h-[300px] relative bg-white rounded-2xl p-3 border border-white shadow-sm">
                    <canvas id="topProductsChartCanvas"></canvas>
                </div>
            </div>

            <!-- Empty State Top 5 Produk -->
            <div id="top-products-empty" class="hidden clay-well p-10 text-center flex-col items-center justify-center">
                <i class="ph ph-chart-bar text-3xl text-admin-textMuted mb-2"></i>
                <p class="text-xs font-bold text-admin-textMuted">Belum ada produk terjual (Lunas/DP) pada rentang tanggal & channel ini.</p>
            </div>
        </div>

        <!-- Distribusi Channel & Akses Cepat Laporan -->
        <div class="clay-card p-6 lg:p-7 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 clay-icon-squircle bg-purple-50 text-admin-sideBg flex items-center justify-center shrink-0">
                        <i class="ph ph-share-network text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-admin-textMain">Distribusi Channel Pesanan</h3>
                        <p class="text-xs font-bold text-admin-textMuted">Pesanan aktif (tidak dibatalkan) pada filter terpilih.</p>
                    </div>
                </div>

                <div class="space-y-3.5">
                    <div class="clay-well p-4 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-admin-sideBg text-white flex items-center justify-center">
                                <i class="ph ph-globe text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs font-black text-admin-textMain">Website E-Commerce</p>
                                <p class="text-[11px] font-bold text-admin-textMuted">Checkout via Katalog Web</p>
                            </div>
                        </div>
                        <span class="text-base font-black text-admin-sideBg num-tabular" id="channel-web-count">0 Order</span>
                    </div>

                    <div class="clay-well p-4 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center">
                                <i class="ph ph-whatsapp-logo text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs font-black text-admin-textMain">WhatsApp Bot</p>
                                <p class="text-[11px] font-bold text-admin-textMuted">Checkout via Chat Otomatis</p>
                            </div>
                        </div>
                        <span class="text-base font-black text-emerald-600 num-tabular" id="channel-wa-count">0 Order</span>
                    </div>
                </div>
            </div>

            <!-- Akses Cepat ke Modul Laporan -->
            <div class="mt-6 pt-5 border-t border-admin-border space-y-2.5 no-print">
                <p class="text-[11px] font-black uppercase tracking-wider text-admin-textMuted">Akses Cepat Laporan</p>
                <a href="/admin/laporan/penjualan" data-report-link="penjualan" class="ux-interactive clay-btn-primary w-full px-4 py-2.5 rounded-2xl font-black text-xs sm:text-sm flex justify-between items-center">
                    <span class="flex items-center gap-2">
                        <i class="ph ph-file-xls text-lg"></i>
                        <span>Buka Laporan & Export</span>
                    </span>
                    <i class="ph ph-arrow-right text-base"></i>
                </a>
                <a href="/admin/daftar_transaksi" class="ux-interactive w-full px-4 py-2.5 rounded-2xl bg-admin-bg hover:bg-purple-100 text-admin-sideBg border border-purple-200 font-black text-xs flex justify-between items-center">
                    <span class="flex items-center gap-2">
                        <i class="ph ph-clipboard-text text-base"></i>
                        <span>Lihat Daftar Transaksi</span>
                    </span>
                    <i class="ph ph-arrow-right text-sm"></i>
                </a>
            </div>
        </div>
    </div>

@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
(function() {
    'use strict';

    let revChartInstance = null;
    let unpaidChartInstance = null;
    let topProductsChartInstance = null;
    let topProductsMode = 'revenue';
    let cachedTopProducts = { revenue: [], qty: [] };
    let fpUniversal = null;
    let activeAbortController = null;
    const activeTimers = new Set();

    function registerTimeout(fn, delay) {
        const id = window.setTimeout(() => {
            activeTimers.delete(id);
            fn();
        }, delay);
        activeTimers.add(id);
        return id;
    }

    function clearAllTimers() {
        activeTimers.forEach((id) => window.clearTimeout(id));
        activeTimers.clear();
    }

    const todayDate = new Date();
    const sevenDaysAgo = new Date();
    sevenDaysAgo.setDate(todayDate.getDate() - 6);

    function toYMD(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${day}`;
    }

    const filterState = {
        start_date: toYMD(sevenDaysAgo),
        end_date: toYMD(todayDate),
        granularity: 'daily',
        order_source: 'all'
    };

    const formatRupiah = (num) => new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(Number(num) || 0);

    function showToast(title, message, isSuccess = true) {
        const toast = document.getElementById('ux-toast');
        const icon  = document.getElementById('ux-toast-icon');
        if (!toast || !icon) return;

        document.getElementById('ux-toast-title').textContent = title;
        document.getElementById('ux-toast-msg').textContent = message;

        icon.className = isSuccess
            ? 'w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0'
            : 'w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0';
        icon.innerHTML = isSuccess
            ? '<i class="ph ph-check-circle text-xl"></i>'
            : '<i class="ph ph-warning-circle text-xl"></i>';

        toast.classList.remove('hidden');
        toast.classList.add('flex');

        registerTimeout(() => {
            toast.classList.remove('flex');
            toast.classList.add('hidden');
        }, 3200);
    }

    // Sinkronkan query parameter (start_date, end_date, order_source) pada semua tombol direct laporan
    function syncDirectReportLinks() {
        const qs = new URLSearchParams({
            start_date: filterState.start_date,
            end_date: filterState.end_date,
            order_source: filterState.order_source
        }).toString();

        const routeMap = {
            penjualan: '/admin/laporan/penjualan',
            pendapatan: '/admin/laporan/pendapatan',
            piutang: '/admin/laporan/piutang',
            'pembatalan-refund': '/admin/laporan/pembatalan-refund'
        };

        document.querySelectorAll('[data-report-link]').forEach((el) => {
            const key = el.getAttribute('data-report-link');
            if (routeMap[key]) {
                el.setAttribute('href', `${routeMap[key]}?${qs}`);
            }
        });
    }

    // --- FETCH DATA REAL DARI CONTROLLER API ---
    function fetchDashboardData() {
        if (activeAbortController) {
            activeAbortController.abort();
        }
        activeAbortController = new AbortController();

        syncDirectReportLinks();

        const loader = document.getElementById('global-loader');
        const loaderBar = document.getElementById('loader-bar');
        if (loader) loader.classList.remove('hidden');
        if (loaderBar) loaderBar.style.transform = 'scaleX(0.7)';

        const params = new URLSearchParams({
            start_date: filterState.start_date,
            end_date: filterState.end_date,
            granularity: filterState.granularity,
            order_source: filterState.order_source
        });

        fetch(`/api/admin/dashboard-finansial?${params.toString()}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            signal: activeAbortController.signal
        })
        .then(async (response) => {
            const res = await response.json();
            if (!response.ok || res.status !== 'success') {
                throw new Error(res.message || `HTTP Error ${response.status}`);
            }
            return res;
        })
        .then((res) => {
            renderDashboardUI(res.data);
        })
        .catch((err) => {
            if (err.name !== 'AbortError') {
                showToast('Gagal Memuat Data', err.message || 'Tidak dapat terhubung ke server finansial.', false);
            }
        })
        .finally(() => {
            if (loaderBar) loaderBar.style.transform = 'scaleX(1)';
            registerTimeout(() => {
                if (loader) loader.classList.add('hidden');
                if (loaderBar) loaderBar.style.transform = 'scaleX(0)';
            }, 250);
        });
    }

    function renderDashboardUI(data) {
        const allTime  = data.all_time_stats || {};
        const filtered = data.filtered_stats || {};

        document.getElementById('active-period-badge').textContent = filtered.period_label || `${filterState.start_date} - ${filterState.end_date}`;
        const channelNames = { all: 'Semua Channel', web: 'Khusus Website', whatsapp: 'Khusus WA Bot' };
        document.getElementById('active-channel-badge').textContent = channelNames[filterState.order_source] || 'Semua Channel';

        // 1. All-Time Stats
        const revTotalAll = Number(allTime.revenue_total || 0);
        const revLunasAll = Number(allTime.revenue_lunas || 0);
        const revDpAll    = Number(allTime.revenue_dp_paid || 0);
        const lunasPct    = revTotalAll > 0 ? Math.round((revLunasAll / revTotalAll) * 100) : 100;
        const dpPct       = revTotalAll > 0 ? Math.max(0, 100 - lunasPct) : 0;

        document.getElementById('alltime-revenue-total').textContent = formatRupiah(revTotalAll);
        document.getElementById('alltime-revenue-lunas').textContent = formatRupiah(revLunasAll);
        document.getElementById('alltime-revenue-dp').textContent    = formatRupiah(revDpAll);
        document.getElementById('alltime-orders-count').textContent  = `${allTime.success_orders || 0} Order Sukses`;
        document.getElementById('alltime-rev-lunas-pct').textContent = `Lunas: ${lunasPct}%`;
        document.getElementById('alltime-rev-dp-pct').textContent    = `DP Masuk: ${dpPct}%`;
        document.getElementById('bar-alltime-lunas').style.width     = `${lunasPct}%`;
        document.getElementById('bar-alltime-dp').style.width        = `${dpPct}%`;

        const unpTotalAll = Number(allTime.unpaid_total || 0);
        const unpDpAll    = Number(allTime.unpaid_dp_sisa || 0);
        const unpFullAll  = Number(allTime.unpaid_full || 0);
        const unpDpPct    = unpTotalAll > 0 ? Math.round((unpDpAll / unpTotalAll) * 100) : 100;
        const unpFullPct  = unpTotalAll > 0 ? Math.max(0, 100 - unpDpPct) : 0;

        document.getElementById('alltime-unpaid-total').textContent   = formatRupiah(unpTotalAll);
        document.getElementById('alltime-unpaid-dp').textContent      = formatRupiah(unpDpAll);
        document.getElementById('alltime-unpaid-full').textContent    = formatRupiah(unpFullAll);
        document.getElementById('alltime-unp-dp-pct').textContent     = `Sisa DP (70%): ${unpDpPct}%`;
        document.getElementById('alltime-unp-full-pct').textContent   = `Unpaid: ${unpFullPct}%`;
        document.getElementById('bar-alltime-unp-dp').style.width     = `${unpDpPct}%`;
        document.getElementById('bar-alltime-unp-full').style.width   = `${unpFullPct}%`;

        // 2. Filtered Stats
        document.getElementById('filtered-revenue-total').textContent = formatRupiah(filtered.revenue_total);
        document.getElementById('filtered-revenue-lunas').textContent = formatRupiah(filtered.revenue_lunas);
        document.getElementById('filtered-revenue-dp').textContent    = formatRupiah(filtered.revenue_dp_paid);

        const revPct = Number(filtered.revenue_growth_pct || 0);
        const revSign = revPct >= 0 ? '+' : '';
        const revGrowthEl = document.getElementById('filtered-rev-growth');
        revGrowthEl.textContent = `${revSign}${revPct}% vs periode lalu`;
        revGrowthEl.className = `clay-badge-pill px-3 py-1 rounded-xl text-xs font-black num-tabular ${revPct >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600'}`;

        document.getElementById('filtered-unpaid-total').textContent = formatRupiah(filtered.unpaid_total);
        document.getElementById('filtered-unpaid-dp').textContent    = formatRupiah(filtered.unpaid_dp_sisa);
        document.getElementById('filtered-unpaid-full').textContent  = formatRupiah(filtered.unpaid_full);

        const unpPct = Number(filtered.unpaid_growth_pct || 0);
        const unpSign = unpPct >= 0 ? '+' : '';
        document.getElementById('filtered-unpaid-growth').textContent = `${unpSign}${unpPct}% vs periode lalu`;

        document.getElementById('filtered-success-orders').textContent  = `${filtered.success_orders || 0} Order`;
        document.getElementById('filtered-aov').textContent             = formatRupiah(filtered.avg_order_value);
        document.getElementById('filtered-unpaid-count').textContent    = `${filtered.unpaid_count || 0} Order`;
        document.getElementById('filtered-cancelled-badge').textContent = `${filtered.cancelled_count || 0} Dibatalkan`;

        // 3. Render 2 Grafik Line
        renderBreakdownCharts(data.charts || {});

        // 4. Render Diagram Batang Top 5 Produk & Channel
        cachedTopProducts.revenue = Array.isArray(data.top_products) ? data.top_products : [];
        cachedTopProducts.qty     = Array.isArray(data.top_products_by_qty) ? data.top_products_by_qty : cachedTopProducts.revenue;
        renderTopProductsBarChart();

        document.getElementById('channel-web-count').textContent = `${data.channel_breakdown?.web_orders || 0} Order`;
        document.getElementById('channel-wa-count').textContent  = `${data.channel_breakdown?.whatsapp_orders || 0} Order`;
    }

    function renderBreakdownCharts(c) {
        const sumRev = (c.revenue_current || []).reduce((a, b) => a + Number(b || 0), 0);
        const sumUnp = (c.unpaid_current || []).reduce((a, b) => a + Number(b || 0), 0);
        document.getElementById('chart-rev-sum').textContent    = formatRupiah(sumRev);
        document.getElementById('chart-unpaid-sum').textContent = formatRupiah(sumUnp);

        if (revChartInstance) { revChartInstance.destroy(); revChartInstance = null; }
        if (unpaidChartInstance) { unpaidChartInstance.destroy(); unpaidChartInstance = null; }

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            elements: { point: { radius: 4, hoverRadius: 6 } },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, padding: 16, font: { family: 'Inter', size: 11, weight: 'bold' } }
                },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            return `${ctx.dataset.label}: ${formatRupiah(ctx.raw)}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [4, 4], color: '#EBE4F2' },
                    ticks: {
                        font: { size: 10, weight: 'bold' },
                        callback: function(val) {
                            if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1) + ' Jt';
                            if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + ' Rb';
                            return 'Rp ' + val;
                        }
                    }
                },
                x: { grid: { display: false }, ticks: { font: { size: 10, weight: 'bold' } } }
            },
            interaction: { mode: 'index', intersect: false }
        };

        revChartInstance = new Chart(document.getElementById('revenueChartCanvas').getContext('2d'), {
            type: 'line',
            data: {
                labels: c.labels || [],
                datasets: [
                    {
                        label: 'Total Kas Masuk (Lunas + DP)',
                        data: c.revenue_current || [],
                        borderColor: '#059669',
                        backgroundColor: 'rgba(5, 150, 105, 0.14)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 3
                    },
                    {
                        label: 'Bayar Penuh (Lunas 100%)',
                        data: c.revenue_lunas || [],
                        borderColor: '#9368B7',
                        backgroundColor: 'transparent',
                        fill: false,
                        tension: 0.35,
                        borderWidth: 2.5
                    },
                    {
                        label: 'Uang DP Masuk (30%)',
                        data: c.revenue_dp || [],
                        borderColor: '#0D9488',
                        backgroundColor: 'transparent',
                        borderDash: [5, 5],
                        fill: false,
                        tension: 0.35,
                        borderWidth: 2
                    }
                ]
            },
            options: commonOptions
        });

        unpaidChartInstance = new Chart(document.getElementById('unpaidChartCanvas').getContext('2d'), {
            type: 'line',
            data: {
                labels: c.labels || [],
                datasets: [
                    {
                        label: 'Total Tagihan Belum Dibayar',
                        data: c.unpaid_current || [],
                        borderColor: '#D97706',
                        backgroundColor: 'rgba(217, 119, 6, 0.14)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 3
                    },
                    {
                        label: 'Sisa Pelunasan DP (70%)',
                        data: c.unpaid_dp_sisa || [],
                        borderColor: '#EA580C',
                        backgroundColor: 'transparent',
                        fill: false,
                        tension: 0.35,
                        borderWidth: 2.5
                    },
                    {
                        label: 'Belum Bayar Sama Sekali (Unpaid 100%)',
                        data: c.unpaid_only || [],
                        borderColor: '#E11D48',
                        backgroundColor: 'transparent',
                        borderDash: [5, 5],
                        fill: false,
                        tension: 0.35,
                        borderWidth: 2
                    }
                ]
            },
            options: commonOptions
        });
    }

    // --- DIAGRAM BATANG TOP 5 VARIAN PRODUK ---
    function renderTopProductsBarChart() {
        const wrapper  = document.getElementById('top-products-chart-wrapper');
        const emptyEl  = document.getElementById('top-products-empty');
        const canvas   = document.getElementById('topProductsChartCanvas');
        const titleEl  = document.getElementById('top-products-title');
        const subEl    = document.getElementById('top-products-subtitle');
        if (!wrapper || !emptyEl || !canvas) return;

        const isQtyMode = topProductsMode === 'qty';
        const list = isQtyMode ? cachedTopProducts.qty : cachedTopProducts.revenue;

        if (titleEl) {
            titleEl.textContent = isQtyMode
                ? '5 Varian Produk Terjual Paling Banyak'
                : '5 Varian Produk Omzet Terbesar';
        }
        if (subEl) {
            subEl.textContent = isQtyMode
                ? 'Diagram batang kuantitas terjual (pcs) dari pesanan sukses pada periode & channel terpilih.'
                : 'Diagram batang omzet dari pesanan sukses (Lunas & DP) pada periode & channel terpilih.';
        }

        if (topProductsChartInstance) {
            topProductsChartInstance.destroy();
            topProductsChartInstance = null;
        }

        if (!list || list.length === 0) {
            wrapper.classList.add('hidden');
            emptyEl.classList.remove('hidden');
            emptyEl.classList.add('flex');
            return;
        }

        emptyEl.classList.add('hidden');
        emptyEl.classList.remove('flex');
        wrapper.classList.remove('hidden');

        const labels = list.map((p) => {
            const name = String(p.name || 'Produk');
            return name.length > 22 ? name.slice(0, 20) + '…' : name;
        });

        const values = list.map((p) => isQtyMode ? Number(p.qty || 0) : Number(p.revenue || 0));
        const barColors = isQtyMode
            ? ['#059669', '#10B981', '#14B8A6', '#0D9488', '#34D399']
            : ['#9368B7', '#A67EC9', '#B38CDA', '#7E54A3', '#C5A3E6'];

        topProductsChartInstance = new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: isQtyMode ? 'Jumlah Terjual' : 'Omzet Produk',
                    data: values,
                    backgroundColor: list.map((_, idx) => barColors[idx % barColors.length]),
                    borderRadius: 10,
                    borderSkipped: false,
                    maxBarThickness: 56
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            title: function(items) {
                                const idx = items[0]?.dataIndex ?? 0;
                                return list[idx]?.name || '';
                            },
                            label: function(ctx) {
                                const item = list[ctx.dataIndex] || {};
                                if (isQtyMode) {
                                    return [
                                        `Terjual: ${Number(item.qty || 0)} pcs (${Number(item.qty_percentage || 0)}%)`,
                                        `Omzet: ${formatRupiah(item.revenue)}`
                                    ];
                                }
                                return [
                                    `Omzet: ${formatRupiah(item.revenue)} (${Number(item.percentage || 0)}%)`,
                                    `Terjual: ${Number(item.qty || 0)} pcs`
                                ];
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [4, 4], color: '#EBE4F2' },
                        ticks: {
                            precision: isQtyMode ? 0 : undefined,
                            font: { size: 10, weight: 'bold' },
                            callback: function(val) {
                                if (isQtyMode) return val + ' pcs';
                                if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1) + ' Jt';
                                if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + ' Rb';
                                return 'Rp ' + val;
                            }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11, weight: 'bold' } }
                    }
                }
            }
        });
    }

    function setGranularityUI(gran) {
        filterState.granularity = gran;
        document.querySelectorAll('.granularity-btn').forEach((btn) => {
            if (btn.dataset.granularity === gran) {
                btn.classList.remove('text-admin-textMuted');
                btn.classList.add('bg-admin-sideBg', 'text-white', 'shadow-sm');
            } else {
                btn.classList.remove('bg-admin-sideBg', 'text-white', 'shadow-sm');
                btn.classList.add('text-admin-textMuted');
            }
        });
    }

    function handleDocClick(e) {
        const presetBtn = e.target.closest('.preset-date-btn');
        if (presetBtn) {
            document.querySelectorAll('.preset-date-btn').forEach((b) => {
                b.classList.remove('bg-white', 'text-admin-sideBg', 'shadow-sm');
                b.classList.add('text-admin-textMuted');
            });
            presetBtn.classList.remove('text-admin-textMuted');
            presetBtn.classList.add('bg-white', 'text-admin-sideBg', 'shadow-sm');

            const preset = presetBtn.dataset.preset;
            const end = new Date();
            let start = new Date();

            if (preset === '7d') {
                start.setDate(end.getDate() - 6);
                setGranularityUI('daily');
            } else if (preset === '30d') {
                start.setDate(end.getDate() - 29);
                setGranularityUI('weekly');
            } else if (preset === 'month') {
                start = new Date(end.getFullYear(), end.getMonth(), 1);
                setGranularityUI('daily');
            } else if (preset === 'year') {
                start = new Date(end.getFullYear(), 0, 1);
                setGranularityUI('monthly');
            }

            filterState.start_date = toYMD(start);
            filterState.end_date   = toYMD(end);
            if (fpUniversal) fpUniversal.setDate([filterState.start_date, filterState.end_date], false);

            fetchDashboardData();
            showToast('Preset Rentang Aktif', `Menampilkan data ${presetBtn.textContent.trim()} (${filterState.start_date} s/d ${filterState.end_date})`);
            return;
        }

        const sourceBtn = e.target.closest('.source-filter-btn');
        if (sourceBtn) {
            document.querySelectorAll('.source-filter-btn').forEach((b) => {
                b.classList.remove('bg-white', 'text-admin-sideBg', 'shadow-sm');
                b.classList.add('text-admin-textMuted');
            });
            sourceBtn.classList.remove('text-admin-textMuted');
            sourceBtn.classList.add('bg-white', 'text-admin-sideBg', 'shadow-sm');
            filterState.order_source = sourceBtn.dataset.source;
            fetchDashboardData();
            showToast('Filter Channel Diubah', `Menampilkan transaksi dari: ${sourceBtn.textContent.trim()}`);
            return;
        }

        const granBtn = e.target.closest('.granularity-btn');
        if (granBtn) {
            const gran = granBtn.dataset.granularity;
            setGranularityUI(gran);

            const sDate = new Date(filterState.start_date + 'T00:00:00');
            const eDate = new Date(filterState.end_date + 'T23:59:59');
            const diffDays = Math.round((eDate - sDate) / 86400000) + 1;

            if (gran === 'weekly' && diffDays < 14) {
                const newStart = new Date(eDate);
                newStart.setDate(eDate.getDate() - 27);
                filterState.start_date = toYMD(newStart);
                if (fpUniversal) fpUniversal.setDate([filterState.start_date, filterState.end_date], false);
            } else if (gran === 'monthly' && diffDays < 45) {
                const newStart = new Date(eDate.getFullYear(), eDate.getMonth() - 5, 1);
                filterState.start_date = toYMD(newStart);
                if (fpUniversal) fpUniversal.setDate([filterState.start_date, filterState.end_date], false);
            } else if (gran === 'yearly' && diffDays < 366) {
                const newStart = new Date(eDate.getFullYear() - 3, 0, 1);
                filterState.start_date = toYMD(newStart);
                if (fpUniversal) fpUniversal.setDate([filterState.start_date, filterState.end_date], false);
            }

            fetchDashboardData();
        }

        const topModeBtn = e.target.closest('.top-prod-mode-btn');
        if (topModeBtn) {
            const mode = topModeBtn.dataset.topMode || 'revenue';
            if (mode !== topProductsMode) {
                topProductsMode = mode;
                document.querySelectorAll('.top-prod-mode-btn').forEach((b) => {
                    const active = b.dataset.topMode === topProductsMode;
                    b.classList.toggle('bg-admin-sideBg', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('shadow-sm', active);
                    b.classList.toggle('text-admin-textMuted', !active);
                });
                renderTopProductsBarChart();
            }
            return;
        }
    }

    function handlePrintClick() {
        window.print();
    }

    function mount() {
        document.addEventListener('click', handleDocClick);
        document.getElementById('btn-print-report')?.addEventListener('click', handlePrintClick);
        window.addEventListener('beforeunload', teardown);

        fpUniversal = flatpickr("#universal-date-range", {
            mode: "range",
            dateFormat: "Y-m-d",
            locale: "id",
            defaultDate: [filterState.start_date, filterState.end_date],
            onChange: function(selectedDates) {
                if (selectedDates.length === 2) {
                    filterState.start_date = flatpickr.formatDate(selectedDates[0], "Y-m-d");
                    filterState.end_date   = flatpickr.formatDate(selectedDates[1], "Y-m-d");

                    document.querySelectorAll('.preset-date-btn').forEach((b) => {
                        b.classList.remove('bg-white', 'text-admin-sideBg', 'shadow-sm');
                        b.classList.add('text-admin-textMuted');
                    });

                    const diffDays = Math.round((selectedDates[1] - selectedDates[0]) / 86400000) + 1;
                    if (diffDays <= 14) setGranularityUI('daily');
                    else if (diffDays <= 62) setGranularityUI('weekly');
                    else if (diffDays <= 366) setGranularityUI('monthly');
                    else setGranularityUI('yearly');

                    fetchDashboardData();
                    showToast('Filter Tanggal Bebas Aktif', `Seluruh data difilter: ${filterState.start_date} s/d ${filterState.end_date}`);
                }
            }
        });

        fetchDashboardData();
    }

    function teardown() {
        document.removeEventListener('click', handleDocClick);
        document.getElementById('btn-print-report')?.removeEventListener('click', handlePrintClick);
        window.removeEventListener('beforeunload', teardown);

        if (activeAbortController) activeAbortController.abort();
        clearAllTimers();
        if (revChartInstance) revChartInstance.destroy();
        if (unpaidChartInstance) unpaidChartInstance.destroy();
        if (topProductsChartInstance) topProductsChartInstance.destroy();
        if (fpUniversal) fpUniversal.destroy();
    }

    mount();
})();
</script>
@endpush
