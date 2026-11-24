@extends('admin.admin_master')

@section('title', 'Laporan Pendapatan - Admin Raya Kitchen')
@section('header_title', 'Laporan Pendapatan')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .lap-card {
        background-color: #FFFFFF;
        border: 1px solid #ECE4F4;
        box-shadow: 0 4px 16px -4px rgba(147, 104, 183, 0.08);
    }
    .num-tabular { font-variant-numeric: tabular-nums; }
    .thin-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
    .thin-scroll::-webkit-scrollbar-track { background: transparent; }
    .thin-scroll::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 9999px; }
    .table-row-hover:hover { background-color: #FAF7FD; }
    .flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange, .flatpickr-day.inRange {
        background: #9368B7 !important;
        border-color: #9368B7 !important;
        color: #FFFFFF !important;
    }
</style>
@endsection

@section('content')
<div class="space-y-5 max-w-full">

    <!-- SUMMARY KPI CARDS -->
    <section aria-label="Ringkasan Pendapatan" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="lap-card rounded-2xl p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-black uppercase tracking-wider text-admin-textMuted">Total Kas Masuk</span>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i class="ph ph-vault text-xl"></i>
                </span>
            </div>
            <p id="sum-total-rev" class="text-xl lg:text-2xl font-black text-emerald-700 num-tabular">Rp 0</p>
            <p id="sum-total-trx" class="text-[11px] font-bold text-admin-textMuted mt-1">Dari 0 transaksi masuk</p>
        </div>

        <div class="lap-card rounded-2xl p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-black uppercase tracking-wider text-admin-textMuted">Kas Lunas (100%)</span>
                <span class="w-9 h-9 rounded-xl bg-purple-50 text-admin-sideBg flex items-center justify-center">
                    <i class="ph ph-seal-check text-xl"></i>
                </span>
            </div>
            <p id="sum-lunas-rev" class="text-xl lg:text-2xl font-black text-admin-sideBg num-tabular">Rp 0</p>
            <p id="sum-lunas-count" class="text-[11px] font-bold text-admin-textMuted mt-1">0 pesanan lunas</p>
        </div>

        <div class="lap-card rounded-2xl p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-black uppercase tracking-wider text-admin-textMuted">Kas Uang Muka (DP)</span>
                <span class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                    <i class="ph ph-coins text-xl"></i>
                </span>
            </div>
            <p id="sum-dp-rev" class="text-xl lg:text-2xl font-black text-teal-700 num-tabular">Rp 0</p>
            <p id="sum-dp-count" class="text-[11px] font-bold text-admin-textMuted mt-1">0 pesanan berstatus DP</p>
        </div>

        <div class="lap-card rounded-2xl p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-black uppercase tracking-wider text-admin-textMuted">Rata-Rata / Order</span>
                <span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="ph ph-chart-line-up text-xl"></i>
                </span>
            </div>
            <p id="sum-avg-rev" class="text-xl lg:text-2xl font-black text-admin-textMain num-tabular">Rp 0</p>
            <p id="sum-method-split" class="text-[11px] font-bold text-admin-textMuted mt-1 truncate">Transfer: Rp 0 • COD: Rp 0</p>
        </div>
    </section>

    <!-- FILTER & EXPORT TOOLBAR -->
    <section aria-label="Filter dan Export Laporan Pendapatan" class="lap-card rounded-2xl p-4 sm:p-5 space-y-4">
        <!-- Baris 1: Periode, Preset & Export -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span id="period-badge" class="px-3 py-1 rounded-xl bg-purple-50 text-admin-sideBg border border-purple-200 text-xs font-black">Memuat periode...</span>
                <div class="inline-flex items-center bg-[#FAF8FC] border border-purple-100 rounded-xl p-1 gap-1" role="group">
                    <button type="button" data-preset="7d" class="preset-btn px-3 py-1.5 rounded-lg text-xs font-black text-admin-textMuted hover:text-admin-textMain">7 Hari</button>
                    <button type="button" data-preset="30d" class="preset-btn px-3 py-1.5 rounded-lg text-xs font-black bg-admin-sideBg text-white">30 Hari</button>
                    <button type="button" data-preset="month" class="preset-btn px-3 py-1.5 rounded-lg text-xs font-black text-admin-textMuted hover:text-admin-textMain">Bulan Ini</button>
                    <button type="button" data-preset="year" class="preset-btn px-3 py-1.5 rounded-lg text-xs font-black text-admin-textMuted hover:text-admin-textMain">Tahun Ini</button>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="btn-export-excel" class="h-10 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs inline-flex items-center gap-2">
                    <i class="ph ph-file-xls text-base"></i>
                    <span>Export Excel</span>
                </button>
                <button type="button" id="btn-export-pdf" class="h-10 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs inline-flex items-center gap-2">
                    <i class="ph ph-file-pdf text-base"></i>
                    <span>Export PDF</span>
                </button>
                <button type="button" id="btn-refresh" title="Muat ulang data" class="h-10 w-10 rounded-xl bg-admin-bg border border-purple-200 text-admin-sideBg hover:bg-admin-sideBg hover:text-white flex items-center justify-center">
                    <i id="icon-refresh" class="ph ph-arrows-clockwise text-base font-bold"></i>
                </button>
            </div>
        </div>

        <!-- Baris 2: Date Picker, Search, Channel, Skema, Metode, Per Page -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 pt-3 border-t border-purple-50">
            <div class="relative lg:col-span-3">
                <i class="ph ph-calendar-blank absolute left-3.5 top-1/2 -translate-y-1/2 text-base text-admin-sideBg pointer-events-none"></i>
                <input type="text" id="date-range-picker" readonly placeholder="Pilih rentang tanggal" class="w-full h-11 pl-10 pr-3 bg-[#FAF8FC] border border-purple-100 rounded-xl text-xs font-black text-admin-textMain cursor-pointer focus:outline-none focus:ring-2 focus:ring-admin-sideBg">
            </div>

            <div class="relative lg:col-span-3">
                <i class="ph ph-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-base text-admin-textMuted pointer-events-none"></i>
                <input type="search" id="search-input" autocomplete="off" placeholder="Cari No. Order, Nama, WA..." class="w-full h-11 pl-10 pr-3 bg-[#FAF8FC] border border-purple-100 rounded-xl text-xs font-bold text-admin-textMain focus:outline-none focus:ring-2 focus:ring-admin-sideBg focus:bg-white">
            </div>

            <div class="lg:col-span-2">
                <select id="filter-source" class="w-full h-11 px-3 bg-[#FAF8FC] border border-purple-100 rounded-xl text-xs font-extrabold text-admin-textMain focus:outline-none focus:ring-2 focus:ring-admin-sideBg">
                    <option value="all">Semua Channel</option>
                    <option value="web">Website</option>
                    <option value="whatsapp">WhatsApp Bot</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <select id="filter-scheme" class="w-full h-11 px-3 bg-[#FAF8FC] border border-purple-100 rounded-xl text-xs font-extrabold text-admin-textMain focus:outline-none focus:ring-2 focus:ring-admin-sideBg">
                    <option value="all">Semua Skema</option>
                    <option value="paid_full">Lunas 100%</option>
                    <option value="paid_dp">DP 30%</option>
                </select>
            </div>

            <div class="lg:col-span-2 grid grid-cols-2 gap-2">
                <select id="filter-method" class="w-full h-11 px-2.5 bg-[#FAF8FC] border border-purple-100 rounded-xl text-xs font-extrabold text-admin-textMain focus:outline-none focus:ring-2 focus:ring-admin-sideBg">
                    <option value="all">Metode</option>
                    <option value="transfer">Transfer</option>
                    <option value="cod">COD</option>
                </select>
                <select id="select-page-size" class="w-full h-11 px-2.5 bg-[#FAF8FC] border border-purple-100 rounded-xl text-xs font-extrabold text-admin-textMain focus:outline-none focus:ring-2 focus:ring-admin-sideBg">
                    <option value="10" selected>10 / hal</option>
                    <option value="25">25 / hal</option>
                    <option value="50">50 / hal</option>
                    <option value="100">100 / hal</option>
                </select>
            </div>
        </div>
    </section>

    <!-- DATATABLE -->
    <section aria-label="Tabel Laporan Pendapatan" class="lap-card rounded-2xl overflow-hidden">
        <!-- Skeleton -->
        <div id="table-skeleton" class="p-5 space-y-3">
            @for ($i = 0; $i < 5; $i++)
            <div class="grid grid-cols-12 gap-3 items-center py-2.5 border-b border-gray-100 animate-pulse">
                <div class="col-span-3 h-4 bg-gray-200 rounded w-36"></div>
                <div class="col-span-2 h-4 bg-gray-200 rounded w-28"></div>
                <div class="col-span-2 h-5 bg-gray-100 rounded w-20"></div>
                <div class="col-span-2 h-4 bg-gray-100 rounded w-24 ml-auto"></div>
                <div class="col-span-3 h-4 bg-gray-200 rounded w-28 ml-auto"></div>
            </div>
            @endfor
        </div>

        <!-- Table Wrapper -->
        <div id="table-wrapper" class="hidden overflow-x-auto thin-scroll">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead>
                    <tr class="bg-[#FAF8FC] border-b border-purple-100 text-[11px] font-black uppercase tracking-wider text-admin-textMuted">
                        <th class="py-3.5 px-4">No. Order & Tgl Bayar</th>
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4 text-center">Channel & Metode</th>
                        <th class="py-3.5 px-4 text-center">Skema</th>
                        <th class="py-3.5 px-4 text-right">Subtotal</th>
                        <th class="py-3.5 px-4 text-right">Ongkir</th>
                        <th class="py-3.5 px-4 text-right">Kas Masuk</th>
                        <th class="py-3.5 px-4 text-right">Sisa Tagihan</th>
                        <th class="py-3.5 px-4 text-center">Nota</th>
                    </tr>
                </thead>
                <tbody id="table-body" class="divide-y divide-gray-100 text-xs sm:text-sm"></tbody>
                <tfoot id="table-foot" class="bg-[#FAF8FC] border-t-2 border-purple-100 text-xs sm:text-sm font-black"></tfoot>
            </table>
        </div>

        <!-- Empty State -->
        <div id="table-empty" class="hidden py-16 px-4 text-center flex-col items-center justify-center">
            <div class="w-16 h-16 rounded-2xl bg-admin-bg flex items-center justify-center text-admin-sideBg mb-3">
                <i class="ph ph-wallet text-3xl"></i>
            </div>
            <p class="font-black text-admin-textMain text-sm mb-1">Belum Ada Kas Masuk</p>
            <p class="text-xs font-medium text-admin-textMuted max-w-xs">Tidak ditemukan pendapatan pada rentang tanggal atau filter yang dipilih.</p>
        </div>

        <!-- Pagination -->
        <div id="pagination-bar" class="hidden px-4 sm:px-5 py-3.5 border-t border-purple-100 bg-[#FAF8FC] flex-wrap items-center justify-between gap-3">
            <p id="pagination-info" class="text-xs font-bold text-admin-textMuted">Menampilkan 0–0 dari 0 transaksi</p>
            <div id="pagination-controls" class="flex flex-wrap items-center gap-1.5"></div>
        </div>
    </section>

</div>

<!-- TOAST -->
<div id="lap-toast" role="status" aria-live="polite" class="fixed top-6 right-6 z-[210] hidden items-center gap-3 px-5 py-3.5 rounded-2xl bg-white border-2 border-purple-100 shadow-2xl max-w-sm">
    <div id="lap-toast-icon" class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
        <i class="ph ph-check-circle text-xl"></i>
    </div>
    <div class="min-w-0 flex-1">
        <p id="lap-toast-title" class="text-xs font-black text-gray-900">Informasi</p>
        <p id="lap-toast-msg" class="text-xs font-semibold text-gray-600 truncate">Berhasil.</p>
    </div>
</div>
@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.2/dist/jspdf.plugin.autotable.min.js"></script>

<script>
(() => {
    'use strict';

    function toYMD(d) {
        return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    }

    const formatRupiah = (n) => new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(Number(n) || 0);

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&' + 'amp;')
            .replace(/</g, '&' + 'lt;')
            .replace(/>/g, '&' + 'gt;')
            .replace(/"/g, '&' + 'quot;')
            .replace(/'/g, '&' + '#039;');
    }

    const urlParams = new URLSearchParams(window.location.search);
    const today = new Date();
    const defaultStart = new Date();
    defaultStart.setDate(today.getDate() - 29);

    const state = {
        start_date: urlParams.get('start_date') || toYMD(defaultStart),
        end_date: urlParams.get('end_date') || toYMD(today),
        order_source: ['all', 'web', 'whatsapp'].includes(urlParams.get('order_source')) ? urlParams.get('order_source') : 'all',
        scheme: 'all',
        method: 'all',
        search: '',
        page: 1,
        pageSize: 10,
        periodLabel: ''
    };

    let masterItems = [];
    let filteredItems = [];
    let fpPicker = null;
    let fetchController = null;
    let toastTimer = null;

    function showToast(title, msg, isSuccess = true) {
        const toast = document.getElementById('lap-toast');
        const icon  = document.getElementById('lap-toast-icon');
        if (!toast || !icon) return;

        if (toastTimer) clearTimeout(toastTimer);
        document.getElementById('lap-toast-title').textContent = title;
        document.getElementById('lap-toast-msg').textContent = msg;

        icon.className = isSuccess
            ? 'w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0'
            : 'w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0';
        icon.innerHTML = isSuccess
            ? '<i class="ph ph-check-circle text-xl"></i>'
            : '<i class="ph ph-warning-circle text-xl"></i>';

        toast.classList.remove('hidden');
        toast.classList.add('flex');
        toastTimer = setTimeout(() => {
            toast.classList.remove('flex');
            toast.classList.add('hidden');
        }, 3000);
    }

    async function fetchData() {
        if (fetchController) fetchController.abort();
        fetchController = new AbortController();

        const skeleton = document.getElementById('table-skeleton');
        const wrapper = document.getElementById('table-wrapper');
        const emptyEl = document.getElementById('table-empty');
        const pagBar  = document.getElementById('pagination-bar');
        const iconRef = document.getElementById('icon-refresh');

        if (iconRef) iconRef.classList.add('animate-spin');
        skeleton?.classList.remove('hidden');
        wrapper?.classList.add('hidden');
        emptyEl?.classList.add('hidden');
        emptyEl?.classList.remove('flex');
        pagBar?.classList.add('hidden');
        pagBar?.classList.remove('flex');

        try {
            const qs = new URLSearchParams({
                start_date: state.start_date,
                end_date: state.end_date,
                order_source: state.order_source
            });

            const res = await fetch(`/api/admin/laporan/pendapatan?${qs.toString()}`, {
                headers: { 'Accept': 'application/json' },
                signal: fetchController.signal
            });
            const json = await res.json();

            if (!res.ok || json.status !== 'success') {
                throw new Error(json.message || 'Gagal memuat laporan pendapatan.');
            }

            const data = json.data;
            state.periodLabel = data.period?.label || `${state.start_date} s/d ${state.end_date}`;
            document.getElementById('period-badge').textContent = state.periodLabel;

            const s = data.summary || {};
            document.getElementById('sum-total-rev').textContent    = formatRupiah(s.total_revenue);
            document.getElementById('sum-total-trx').textContent    = `Dari ${s.total_transactions || 0} transaksi masuk`;
            document.getElementById('sum-lunas-rev').textContent    = formatRupiah(s.revenue_lunas);
            document.getElementById('sum-lunas-count').textContent  = `${s.lunas_count || 0} pesanan lunas`;
            document.getElementById('sum-dp-rev').textContent       = formatRupiah(s.revenue_dp);
            document.getElementById('sum-dp-count').textContent     = `${s.dp_count || 0} pesanan berstatus DP`;
            document.getElementById('sum-avg-rev').textContent      = formatRupiah(s.avg_revenue);
            document.getElementById('sum-method-split').textContent = `Transfer: ${formatRupiah(s.transfer_revenue)} • COD: ${formatRupiah(s.cod_revenue)}`;

            masterItems = Array.isArray(data.items) ? data.items : [];
            state.page = 1;
            applyFilterAndRender();
        } catch (err) {
            if (err.name !== 'AbortError') {
                showToast('Gagal Memuat', err.message || 'Gangguan jaringan.', false);
            }
        } finally {
            skeleton?.classList.add('hidden');
            if (iconRef) iconRef.classList.remove('animate-spin');
        }
    }

    function applyFilterAndRender() {
        const kw = state.search.toLowerCase().trim();

        filteredItems = masterItems.filter(item => {
            const matchScheme = state.scheme === 'all' ? true : item.scheme_key === state.scheme;
            const matchMethod = state.method === 'all' ? true : item.payment_method === state.method;
            const hay = `${item.order_number} ${item.recipient_name} ${item.recipient_whatsapp}`.toLowerCase();
            const matchSearch = kw === '' ? true : hay.includes(kw);
            return matchScheme && matchMethod && matchSearch;
        });

        renderTable();
    }

    function renderTable() {
        const tbody   = document.getElementById('table-body');
        const tfoot   = document.getElementById('table-foot');
        const wrapper = document.getElementById('table-wrapper');
        const emptyEl = document.getElementById('table-empty');
        const pagBar  = document.getElementById('pagination-bar');

        const total = filteredItems.length;
        if (total === 0) {
            wrapper.classList.add('hidden');
            pagBar.classList.add('hidden');
            pagBar.classList.remove('flex');
            emptyEl.classList.remove('hidden');
            emptyEl.classList.add('flex');
            tbody.innerHTML = '';
            tfoot.innerHTML = '';
            return;
        }

        emptyEl.classList.add('hidden');
        emptyEl.classList.remove('flex');
        wrapper.classList.remove('hidden');
        pagBar.classList.remove('hidden');
        pagBar.classList.add('flex');

        const totalPages = Math.max(1, Math.ceil(total / state.pageSize));
        if (state.page > totalPages) state.page = totalPages;

        const startIdx = (state.page - 1) * state.pageSize;
        const endIdx   = Math.min(startIdx + state.pageSize, total);
        const slice    = filteredItems.slice(startIdx, endIdx);

        tbody.innerHTML = slice.map(item => {
            const chBadge = item.order_source === 'whatsapp'
                ? '<span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-black">WA</span>'
                : '<span class="px-2 py-0.5 rounded bg-purple-50 text-admin-sideBg border border-purple-200 text-[10px] font-black">WEB</span>';

            const schemeBadge = item.scheme_key === 'paid_full'
                ? '<span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-black uppercase">Lunas 100%</span>'
                : '<span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-black uppercase">DP 30%</span>';

            return `
                <tr class="table-row-hover align-middle">
                    <td class="py-3.5 px-4 whitespace-nowrap">
                        <p class="font-black text-admin-sideBg num-tabular">#${escapeHtml(item.order_number)}</p>
                        <p class="text-[11px] font-semibold text-admin-textMuted mt-0.5">${escapeHtml(item.paid_at_formatted)}</p>
                    </td>
                    <td class="py-3.5 px-4">
                        <p class="font-bold text-admin-textMain truncate max-w-[180px]">${escapeHtml(item.recipient_name)}</p>
                        <p class="text-[11px] font-semibold text-admin-textMuted">${escapeHtml(item.recipient_whatsapp)} • ${item.items_count} pcs</p>
                    </td>
                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                        ${chBadge}
                        <span class="ml-1 px-2 py-0.5 rounded bg-gray-100 text-admin-textMuted text-[10px] font-black uppercase">${escapeHtml(item.payment_method)}</span>
                    </td>
                    <td class="py-3.5 px-4 text-center whitespace-nowrap">${schemeBadge}</td>
                    <td class="py-3.5 px-4 text-right font-semibold text-admin-textMain num-tabular whitespace-nowrap">${formatRupiah(item.subtotal_items)}</td>
                    <td class="py-3.5 px-4 text-right font-semibold text-admin-textMuted num-tabular whitespace-nowrap">${item.shipping_cost > 0 ? formatRupiah(item.shipping_cost) : 'GRATIS'}</td>
                    <td class="py-3.5 px-4 text-right font-black text-emerald-700 num-tabular whitespace-nowrap">${formatRupiah(item.paid_amount)}</td>
                    <td class="py-3.5 px-4 text-right font-bold ${item.remaining_amount > 0 ? 'text-amber-600' : 'text-gray-400'} num-tabular whitespace-nowrap">${formatRupiah(item.remaining_amount)}</td>
                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                        <a href="${escapeHtml(item.nota_url)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-admin-bg hover:bg-admin-sideBg text-admin-sideBg hover:text-white border border-purple-200 font-black text-xs">
                            <i class="ph ph-receipt text-sm"></i>
                            <span>Nota</span>
                        </a>
                    </td>
                </tr>
            `;
        }).join('');

        const sumSub  = filteredItems.reduce((a, b) => a + Number(b.subtotal_items || 0), 0);
        const sumShip = filteredItems.reduce((a, b) => a + Number(b.shipping_cost || 0), 0);
        const sumPaid = filteredItems.reduce((a, b) => a + Number(b.paid_amount || 0), 0);
        const sumRem  = filteredItems.reduce((a, b) => a + Number(b.remaining_amount || 0), 0);

        tfoot.innerHTML = `
            <tr>
                <td colspan="4" class="py-3.5 px-4 text-right uppercase text-[11px] tracking-wider text-admin-textMuted">Total (${total} Transaksi Terfilter)</td>
                <td class="py-3.5 px-4 text-right text-admin-textMain num-tabular whitespace-nowrap">${formatRupiah(sumSub)}</td>
                <td class="py-3.5 px-4 text-right text-admin-textMuted num-tabular whitespace-nowrap">${formatRupiah(sumShip)}</td>
                <td class="py-3.5 px-4 text-right text-emerald-700 num-tabular whitespace-nowrap">${formatRupiah(sumPaid)}</td>
                <td class="py-3.5 px-4 text-right text-amber-600 num-tabular whitespace-nowrap">${formatRupiah(sumRem)}</td>
                <td></td>
            </tr>
        `;

        renderPagination(total, startIdx + 1, endIdx, totalPages);
    }

    function renderPagination(total, fromNum, toNum, totalPages) {
        document.getElementById('pagination-info').textContent = `Menampilkan ${fromNum}–${toNum} dari ${total} transaksi`;
        const ctrl = document.getElementById('pagination-controls');

        let html = `
            <button type="button" class="btn-page px-3 h-9 rounded-xl border text-xs font-black ${state.page <= 1 ? 'bg-gray-50 border-gray-200 text-gray-400 cursor-not-allowed' : 'bg-white border-purple-200 text-admin-textMain hover:bg-purple-50'}" data-page="${state.page - 1}" ${state.page <= 1 ? 'disabled' : ''}>Prev</button>
        `;

        for (let p = 1; p <= totalPages; p++) {
            if (totalPages > 7 && Math.abs(p - state.page) > 1 && p !== 1 && p !== totalPages) {
                if (p === 2 || p === totalPages - 1) html += '<span class="px-1.5 text-xs font-bold text-admin-textMuted">...</span>';
                continue;
            }
            const active = p === state.page;
            html += `<button type="button" class="btn-page min-w-[36px] h-9 px-2.5 rounded-xl border text-xs font-black ${active ? 'bg-admin-sideBg border-admin-sideBg text-white' : 'bg-white border-purple-200 text-admin-textMain hover:bg-purple-50'}" data-page="${p}">${p}</button>`;
        }

        html += `
            <button type="button" class="btn-page px-3 h-9 rounded-xl border text-xs font-black ${state.page >= totalPages ? 'bg-gray-50 border-gray-200 text-gray-400 cursor-not-allowed' : 'bg-white border-purple-200 text-admin-textMain hover:bg-purple-50'}" data-page="${state.page + 1}" ${state.page >= totalPages ? 'disabled' : ''}>Next</button>
        `;

        ctrl.innerHTML = html;
    }

    // =========================================================================
    // EXPORT EXCEL (.xlsx) & PDF
    // =========================================================================
    function exportToExcel() {
        if (filteredItems.length === 0) {
            showToast('Data Kosong', 'Tidak ada data pendapatan untuk diekspor.', false);
            return;
        }
        if (typeof XLSX === 'undefined') {
            showToast('Library Belum Siap', 'Library Excel gagal dimuat, coba muat ulang halaman.', false);
            return;
        }

        const rows = filteredItems.map((item, idx) => ({
            'No': idx + 1,
            'No. Order': item.order_number,
            'Waktu Bayar': item.paid_at_formatted,
            'Pelanggan': item.recipient_name,
            'No. WA': item.recipient_whatsapp,
            'Channel': item.order_source.toUpperCase(),
            'Metode': item.payment_method.toUpperCase(),
            'Skema': item.scheme_label,
            'Subtotal Produk (Rp)': item.subtotal_items,
            'Ongkir (Rp)': item.shipping_cost,
            'Kas Masuk (Rp)': item.paid_amount,
            'Sisa Tagihan (Rp)': item.remaining_amount
        }));

        const sumSub  = filteredItems.reduce((a, b) => a + b.subtotal_items, 0);
        const sumShip = filteredItems.reduce((a, b) => a + b.shipping_cost, 0);
        const sumPaid = filteredItems.reduce((a, b) => a + b.paid_amount, 0);
        const sumRem  = filteredItems.reduce((a, b) => a + b.remaining_amount, 0);

        rows.push({
            'No': '',
            'No. Order': 'TOTAL',
            'Waktu Bayar': '',
            'Pelanggan': '',
            'No. WA': '',
            'Channel': '',
            'Metode': '',
            'Skema': '',
            'Subtotal Produk (Rp)': sumSub,
            'Ongkir (Rp)': sumShip,
            'Kas Masuk (Rp)': sumPaid,
            'Sisa Tagihan (Rp)': sumRem
        });

        const ws = XLSX.utils.json_to_sheet(rows);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, 'Laporan Pendapatan');
        XLSX.writeFile(wb, `Laporan_Pendapatan_RayaKitchen_${state.start_date}_sd_${state.end_date}.xlsx`);
        showToast('Export Excel Berhasil', `${filteredItems.length} baris berhasil diunduh (.xlsx).`);
    }

    function exportToPdf() {
        if (filteredItems.length === 0) {
            showToast('Data Kosong', 'Tidak ada data pendapatan untuk diekspor.', false);
            return;
        }
        if (!window.jspdf || !window.jspdf.jsPDF) {
            window.print();
            return;
        }

        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });

        doc.setFontSize(15);
        doc.setFont(undefined, 'bold');
        doc.text('LAPORAN PENDAPATAN (KAS MASUK) - RAYA KITCHEN', 14, 15);

        doc.setFontSize(9);
        doc.setFont(undefined, 'normal');
        const chLabel = state.order_source === 'all' ? 'Semua Channel' : (state.order_source === 'web' ? 'Website' : 'WhatsApp Bot');
        doc.text(`Periode: ${state.periodLabel}  |  Channel: ${chLabel}  |  Skema: ${state.scheme === 'all' ? 'Semua' : state.scheme}`, 14, 21);

        const body = filteredItems.map((item, idx) => [
            idx + 1,
            `#${item.order_number}`,
            item.paid_at_formatted,
            item.recipient_name,
            `${item.order_source.toUpperCase()} / ${item.payment_method.toUpperCase()}`,
            item.scheme_label,
            formatRupiah(item.subtotal_items),
            formatRupiah(item.shipping_cost),
            formatRupiah(item.paid_amount),
            formatRupiah(item.remaining_amount)
        ]);

        const sumSub  = filteredItems.reduce((a, b) => a + b.subtotal_items, 0);
        const sumShip = filteredItems.reduce((a, b) => a + b.shipping_cost, 0);
        const sumPaid = filteredItems.reduce((a, b) => a + b.paid_amount, 0);
        const sumRem  = filteredItems.reduce((a, b) => a + b.remaining_amount, 0);

        doc.autoTable({
            startY: 26,
            head: [['No', 'No. Order', 'Waktu Bayar', 'Pelanggan', 'Ch / Metode', 'Skema', 'Subtotal', 'Ongkir', 'Kas Masuk', 'Sisa']],
            body,
            foot: [['', 'TOTAL', '', '', '', '', formatRupiah(sumSub), formatRupiah(sumShip), formatRupiah(sumPaid), formatRupiah(sumRem)]],
            theme: 'grid',
            styles: { fontSize: 8, cellPadding: 2.2 },
            headStyles: { fillColor: [5, 150, 105], textColor: 255, fontStyle: 'bold' },
            footStyles: { fillColor: [236, 253, 245], textColor: [6, 95, 70], fontStyle: 'bold' },
            columnStyles: {
                0: { halign: 'center', cellWidth: 9 },
                4: { halign: 'center' },
                5: { halign: 'center' },
                6: { halign: 'right' },
                7: { halign: 'right' },
                8: { halign: 'right' },
                9: { halign: 'right' }
            }
        });

        doc.save(`Laporan_Pendapatan_RayaKitchen_${state.start_date}_sd_${state.end_date}.pdf`);
        showToast('Export PDF Berhasil', `${filteredItems.length} baris berhasil diekspor ke PDF.`);
    }

    // =========================================================================
    // INIT
    // =========================================================================
    function init() {
        document.getElementById('filter-source').value = state.order_source;

        fpPicker = flatpickr('#date-range-picker', {
            mode: 'range',
            dateFormat: 'Y-m-d',
            locale: 'id',
            defaultDate: [state.start_date, state.end_date],
            onChange: (dates) => {
                if (dates.length === 2) {
                    state.start_date = flatpickr.formatDate(dates[0], 'Y-m-d');
                    state.end_date   = flatpickr.formatDate(dates[1], 'Y-m-d');
                    document.querySelectorAll('.preset-btn').forEach(b => {
                        b.classList.remove('bg-admin-sideBg', 'text-white');
                        b.classList.add('text-admin-textMuted');
                    });
                    fetchData();
                }
            }
        });

        if (urlParams.has('start_date') || urlParams.has('end_date')) {
            document.querySelectorAll('.preset-btn').forEach(b => {
                b.classList.remove('bg-admin-sideBg', 'text-white');
                b.classList.add('text-admin-textMuted');
            });
        }

        document.querySelectorAll('.preset-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.preset-btn').forEach(b => {
                    b.classList.remove('bg-admin-sideBg', 'text-white');
                    b.classList.add('text-admin-textMuted');
                });
                btn.classList.remove('text-admin-textMuted');
                btn.classList.add('bg-admin-sideBg', 'text-white');

                const end = new Date();
                let start = new Date();
                const p = btn.dataset.preset;
                if (p === '7d') start.setDate(end.getDate() - 6);
                else if (p === '30d') start.setDate(end.getDate() - 29);
                else if (p === 'month') start = new Date(end.getFullYear(), end.getMonth(), 1);
                else if (p === 'year') start = new Date(end.getFullYear(), 0, 1);

                state.start_date = toYMD(start);
                state.end_date   = toYMD(end);
                fpPicker?.setDate([state.start_date, state.end_date], false);
                fetchData();
            });
        });

        document.getElementById('filter-source').addEventListener('change', (e) => {
            state.order_source = e.target.value;
            fetchData();
        });

        document.getElementById('filter-scheme').addEventListener('change', (e) => {
            state.scheme = e.target.value;
            state.page = 1;
            applyFilterAndRender();
        });

        document.getElementById('filter-method').addEventListener('change', (e) => {
            state.method = e.target.value;
            state.page = 1;
            applyFilterAndRender();
        });

        document.getElementById('search-input').addEventListener('input', (e) => {
            state.search = e.target.value || '';
            state.page = 1;
            applyFilterAndRender();
        });

        document.getElementById('select-page-size').addEventListener('change', (e) => {
            state.pageSize = Math.max(1, parseInt(e.target.value, 10) || 10);
            state.page = 1;
            applyFilterAndRender();
        });

        document.getElementById('pagination-controls').addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-page');
            if (!btn || btn.disabled) return;
            const next = parseInt(btn.dataset.page, 10);
            if (!Number.isNaN(next) && next !== state.page) {
                state.page = next;
                renderTable();
            }
        });

        document.getElementById('btn-refresh').addEventListener('click', fetchData);
        document.getElementById('btn-export-excel').addEventListener('click', exportToExcel);
        document.getElementById('btn-export-pdf').addEventListener('click', exportToPdf);

        fetchData();
    }

    document.addEventListener('DOMContentLoaded', init, { once: true });
    window.addEventListener('pagehide', () => {
        if (fetchController) fetchController.abort();
        if (fpPicker) fpPicker.destroy();
        if (toastTimer) clearTimeout(toastTimer);
    }, { once: true });
})();
</script>
@endpush