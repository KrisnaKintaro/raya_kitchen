@extends('admin.admin_master')

@section('title', 'Laporan Piutang - Admin Raya Kitchen')
@section('header_title', 'Laporan Piutang')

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
    <section aria-label="Ringkasan Piutang" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="lap-card rounded-2xl p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-black uppercase tracking-wider text-admin-textMuted">Total Piutang Aktif</span>
                <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="ph ph-hand-coins text-xl"></i>
                </span>
            </div>
            <p id="sum-total-unpaid" class="text-xl lg:text-2xl font-black text-amber-700 num-tabular">Rp 0</p>
            <p id="sum-total-orders" class="text-[11px] font-bold text-admin-textMuted mt-1">Dari 0 pesanan belum lunas</p>
        </div>

        <div class="lap-card rounded-2xl p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-black uppercase tracking-wider text-admin-textMuted">Sisa Pelunasan DP (70%)</span>
                <span class="w-9 h-9 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                    <i class="ph ph-clock-countdown text-xl"></i>
                </span>
            </div>
            <p id="sum-dp-sisa" class="text-xl lg:text-2xl font-black text-orange-600 num-tabular">Rp 0</p>
            <p id="sum-dp-count" class="text-[11px] font-bold text-admin-textMuted mt-1">0 pesanan menunggu pelunasan</p>
        </div>

        <div class="lap-card rounded-2xl p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-black uppercase tracking-wider text-admin-textMuted">Belum Bayar (Unpaid)</span>
                <span class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <i class="ph ph-warning-circle text-xl"></i>
                </span>
            </div>
            <p id="sum-unpaid-full" class="text-xl lg:text-2xl font-black text-rose-600 num-tabular">Rp 0</p>
            <p id="sum-unpaid-count" class="text-[11px] font-bold text-admin-textMuted mt-1">0 pesanan belum dibayar</p>
        </div>

        <div class="lap-card rounded-2xl p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-black uppercase tracking-wider text-admin-textMuted">Jatuh Tempo (≤ Hari Ini)</span>
                <span class="w-9 h-9 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                    <i class="ph ph-calendar-x text-xl"></i>
                </span>
            </div>
            <p id="sum-due-amount" class="text-xl lg:text-2xl font-black text-red-600 num-tabular">Rp 0</p>
            <p id="sum-due-count" class="text-[11px] font-bold text-admin-textMuted mt-1">0 pesanan perlu ditindaklanjuti</p>
        </div>
    </section>

    <!-- FILTER & EXPORT TOOLBAR -->
    <section aria-label="Filter dan Export Laporan Piutang" class="lap-card rounded-2xl p-4 sm:p-5 space-y-4">
        <!-- Baris 1: Periode, Preset & Export -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span id="period-badge" class="px-3 py-1 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 text-xs font-black">Memuat periode...</span>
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

        <!-- Baris 2: Date Picker, Search, Channel, Jenis Piutang, Metode, Per Page -->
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
                <select id="filter-type" class="w-full h-11 px-3 bg-[#FAF8FC] border border-purple-100 rounded-xl text-xs font-extrabold text-admin-textMain focus:outline-none focus:ring-2 focus:ring-admin-sideBg">
                    <option value="all">Semua Tagihan</option>
                    <option value="paid_dp">Sisa DP (70%)</option>
                    <option value="unpaid">Belum Bayar (Unpaid)</option>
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
    <section aria-label="Tabel Laporan Piutang" class="lap-card rounded-2xl overflow-hidden">
        <!-- Skeleton -->
        <div id="table-skeleton" class="p-5 space-y-3">
            @for ($i = 0; $i < 5; $i++)
            <div class="grid grid-cols-12 gap-3 items-center py-2.5 border-b border-gray-100 animate-pulse">
                <div class="col-span-3 h-4 bg-gray-200 rounded w-36"></div>
                <div class="col-span-2 h-4 bg-gray-200 rounded w-28"></div>
                <div class="col-span-2 h-5 bg-gray-100 rounded w-24"></div>
                <div class="col-span-2 h-4 bg-gray-100 rounded w-20 ml-auto"></div>
                <div class="col-span-3 h-4 bg-gray-200 rounded w-28 ml-auto"></div>
            </div>
            @endfor
        </div>

        <!-- Table Wrapper -->
        <div id="table-wrapper" class="hidden overflow-x-auto thin-scroll">
            <table class="w-full text-left border-collapse min-w-[1040px]">
                <thead>
                    <tr class="bg-[#FAF8FC] border-b border-purple-100 text-[11px] font-black uppercase tracking-wider text-admin-textMuted">
                        <th class="py-3.5 px-4">No. Order & Tgl Order</th>
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4 text-center">Jadwal Kirim</th>
                        <th class="py-3.5 px-4 text-center">Jenis Tagihan</th>
                        <th class="py-3.5 px-4 text-right">Total Nota</th>
                        <th class="py-3.5 px-4 text-right">Sudah Dibayar</th>
                        <th class="py-3.5 px-4 text-right">Sisa Tagihan</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="table-body" class="divide-y divide-gray-100 text-xs sm:text-sm"></tbody>
                <tfoot id="table-foot" class="bg-[#FAF8FC] border-t-2 border-purple-100 text-xs sm:text-sm font-black"></tfoot>
            </table>
        </div>

        <!-- Empty State -->
        <div id="table-empty" class="hidden py-16 px-4 text-center flex-col items-center justify-center">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600 mb-3">
                <i class="ph ph-check-circle text-3xl"></i>
            </div>
            <p class="font-black text-admin-textMain text-sm mb-1">Tidak Ada Tagihan Piutang</p>
            <p class="text-xs font-medium text-admin-textMuted max-w-xs">Seluruh pesanan pada rentang tanggal dan filter ini sudah lunas atau tidak memiliki tagihan gantung.</p>
        </div>

        <!-- Pagination -->
        <div id="pagination-bar" class="hidden px-4 sm:px-5 py-3.5 border-t border-purple-100 bg-[#FAF8FC] flex-wrap items-center justify-between gap-3">
            <p id="pagination-info" class="text-xs font-bold text-admin-textMuted">Menampilkan 0–0 dari 0 tagihan</p>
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
        type: 'all',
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

            const res = await fetch(`/api/admin/laporan/piutang?${qs.toString()}`, {
                headers: { 'Accept': 'application/json' },
                signal: fetchController.signal
            });
            const json = await res.json();

            if (!res.ok || json.status !== 'success') {
                throw new Error(json.message || 'Gagal memuat laporan piutang.');
            }

            const data = json.data;
            state.periodLabel = data.period?.label || `${state.start_date} s/d ${state.end_date}`;
            document.getElementById('period-badge').textContent = state.periodLabel;

            const s = data.summary || {};
            document.getElementById('sum-total-unpaid').textContent = formatRupiah(s.total_unpaid);
            document.getElementById('sum-total-orders').textContent = `Dari ${s.total_orders || 0} pesanan belum lunas`;
            document.getElementById('sum-dp-sisa').textContent      = formatRupiah(s.unpaid_dp_sisa);
            document.getElementById('sum-dp-count').textContent     = `${s.dp_count || 0} pesanan menunggu pelunasan`;
            document.getElementById('sum-unpaid-full').textContent  = formatRupiah(s.unpaid_full);
            document.getElementById('sum-unpaid-count').textContent = `${s.unpaid_count || 0} pesanan belum dibayar`;
            document.getElementById('sum-due-amount').textContent   = formatRupiah(s.due_soon_amount);
            document.getElementById('sum-due-count').textContent    = `${s.due_soon_count || 0} pesanan perlu ditindaklanjuti`;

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
            const matchType   = state.type === 'all' ? true : item.piutang_type === state.type;
            const matchMethod = state.method === 'all' ? true : item.payment_method === state.method;
            const hay = `${item.order_number} ${item.recipient_name} ${item.recipient_whatsapp}`.toLowerCase();
            const matchSearch = kw === '' ? true : hay.includes(kw);
            return matchType && matchMethod && matchSearch;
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
                ? '<span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-black">WA</span>'
                : '<span class="px-1.5 py-0.5 rounded bg-purple-50 text-admin-sideBg border border-purple-200 text-[10px] font-black">WEB</span>';

            const typeBadge = item.piutang_type === 'paid_dp'
                ? '<span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-black uppercase">Sisa DP (70%)</span>'
                : '<span class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-black uppercase">Unpaid 100%</span>';

            const dueBadge = item.is_due_or_past
                ? `<span class="block text-[10px] font-black text-red-600 mt-0.5">Jatuh Tempo</span>`
                : '';

            const waBtn = item.wa_chat_url
                ? `<a href="${escapeHtml(item.wa_chat_url)}" target="_blank" rel="noopener noreferrer" title="Tagih via WhatsApp" class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white border border-emerald-200"><i class="ph ph-whatsapp-logo text-base"></i></a>`
                : '';

            return `
                <tr class="table-row-hover align-middle">
                    <td class="py-3.5 px-4 whitespace-nowrap">
                        <div class="flex items-center gap-1.5">
                            <span class="font-black text-admin-sideBg num-tabular">#${escapeHtml(item.order_number)}</span>
                            ${chBadge}
                        </div>
                        <p class="text-[11px] font-semibold text-admin-textMuted mt-0.5">${escapeHtml(item.created_at_formatted)}</p>
                    </td>
                    <td class="py-3.5 px-4">
                        <p class="font-bold text-admin-textMain truncate max-w-[180px]">${escapeHtml(item.recipient_name)}</p>
                        <p class="text-[11px] font-semibold text-admin-textMuted">${escapeHtml(item.recipient_whatsapp)} • ${item.items_count} pcs</p>
                    </td>
                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                        <span class="text-xs font-bold text-admin-textMain">${escapeHtml(item.delivery_date_formatted)}</span>
                        ${dueBadge}
                    </td>
                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                        ${typeBadge}
                        <p class="text-[10px] font-bold text-admin-textMuted uppercase mt-1">${escapeHtml(item.payment_method)}</p>
                    </td>
                    <td class="py-3.5 px-4 text-right font-bold text-admin-textMain num-tabular whitespace-nowrap">${formatRupiah(item.total_amount)}</td>
                    <td class="py-3.5 px-4 text-right font-bold text-emerald-600 num-tabular whitespace-nowrap">${formatRupiah(item.paid_amount)}</td>
                    <td class="py-3.5 px-4 text-right font-black text-amber-700 num-tabular whitespace-nowrap">${formatRupiah(item.remaining_amount)}</td>
                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                        <div class="inline-flex items-center gap-1.5">
                            ${waBtn}
                            <a href="${escapeHtml(item.nota_url)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 px-2.5 h-8 rounded-xl bg-admin-bg hover:bg-admin-sideBg text-admin-sideBg hover:text-white border border-purple-200 font-black text-xs">
                                <i class="ph ph-receipt text-sm"></i>
                                <span>Nota</span>
                            </a>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        const sumTot  = filteredItems.reduce((a, b) => a + Number(b.total_amount || 0), 0);
        const sumPaid = filteredItems.reduce((a, b) => a + Number(b.paid_amount || 0), 0);
        const sumRem  = filteredItems.reduce((a, b) => a + Number(b.remaining_amount || 0), 0);

        tfoot.innerHTML = `
            <tr>
                <td colspan="4" class="py-3.5 px-4 text-right uppercase text-[11px] tracking-wider text-admin-textMuted">Total (${total} Tagihan Terfilter)</td>
                <td class="py-3.5 px-4 text-right text-admin-textMain num-tabular whitespace-nowrap">${formatRupiah(sumTot)}</td>
                <td class="py-3.5 px-4 text-right text-emerald-600 num-tabular whitespace-nowrap">${formatRupiah(sumPaid)}</td>
                <td class="py-3.5 px-4 text-right text-amber-700 num-tabular whitespace-nowrap">${formatRupiah(sumRem)}</td>
                <td></td>
            </tr>
        `;

        renderPagination(total, startIdx + 1, endIdx, totalPages);
    }

    function renderPagination(total, fromNum, toNum, totalPages) {
        document.getElementById('pagination-info').textContent = `Menampilkan ${fromNum}–${toNum} dari ${total} tagihan`;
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
            showToast('Data Kosong', 'Tidak ada data piutang untuk diekspor.', false);
            return;
        }
        if (typeof XLSX === 'undefined') {
            showToast('Library Belum Siap', 'Library Excel gagal dimuat, coba muat ulang halaman.', false);
            return;
        }

        const rows = filteredItems.map((item, idx) => ({
            'No': idx + 1,
            'No. Order': item.order_number,
            'Tanggal Order': item.created_at_formatted,
            'Jadwal Kirim': item.delivery_date_formatted,
            'Pelanggan': item.recipient_name,
            'No. WA': item.recipient_whatsapp,
            'Channel': item.order_source.toUpperCase(),
            'Metode': item.payment_method.toUpperCase(),
            'Jenis Tagihan': item.piutang_label,
            'Total Nota (Rp)': item.total_amount,
            'Sudah Dibayar (Rp)': item.paid_amount,
            'Sisa Tagihan (Rp)': item.remaining_amount
        }));

        const sumTot  = filteredItems.reduce((a, b) => a + b.total_amount, 0);
        const sumPaid = filteredItems.reduce((a, b) => a + b.paid_amount, 0);
        const sumRem  = filteredItems.reduce((a, b) => a + b.remaining_amount, 0);

        rows.push({
            'No': '',
            'No. Order': 'TOTAL',
            'Tanggal Order': '',
            'Jadwal Kirim': '',
            'Pelanggan': '',
            'No. WA': '',
            'Channel': '',
            'Metode': '',
            'Jenis Tagihan': '',
            'Total Nota (Rp)': sumTot,
            'Sudah Dibayar (Rp)': sumPaid,
            'Sisa Tagihan (Rp)': sumRem
        });

        const ws = XLSX.utils.json_to_sheet(rows);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, 'Laporan Piutang');
        XLSX.writeFile(wb, `Laporan_Piutang_RayaKitchen_${state.start_date}_sd_${state.end_date}.xlsx`);
        showToast('Export Excel Berhasil', `${filteredItems.length} baris berhasil diunduh (.xlsx).`);
    }

    function exportToPdf() {
        if (filteredItems.length === 0) {
            showToast('Data Kosong', 'Tidak ada data piutang untuk diekspor.', false);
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
        doc.text('LAPORAN PIUTANG & TAGIHAN BELUM LUNAS - RAYA KITCHEN', 14, 15);

        doc.setFontSize(9);
        doc.setFont(undefined, 'normal');
        const chLabel = state.order_source === 'all' ? 'Semua Channel' : (state.order_source === 'web' ? 'Website' : 'WhatsApp Bot');
        doc.text(`Periode: ${state.periodLabel}  |  Channel: ${chLabel}  |  Jenis: ${state.type === 'all' ? 'Semua' : state.type}`, 14, 21);

        const body = filteredItems.map((item, idx) => [
            idx + 1,
            `#${item.order_number}`,
            item.delivery_date_formatted,
            `${item.recipient_name} (${item.recipient_whatsapp})`,
            `${item.order_source.toUpperCase()} / ${item.payment_method.toUpperCase()}`,
            item.piutang_label,
            formatRupiah(item.total_amount),
            formatRupiah(item.paid_amount),
            formatRupiah(item.remaining_amount)
        ]);

        const sumTot  = filteredItems.reduce((a, b) => a + b.total_amount, 0);
        const sumPaid = filteredItems.reduce((a, b) => a + b.paid_amount, 0);
        const sumRem  = filteredItems.reduce((a, b) => a + b.remaining_amount, 0);

        doc.autoTable({
            startY: 26,
            head: [['No', 'No. Order', 'Jadwal Kirim', 'Pelanggan', 'Ch / Metode', 'Jenis Tagihan', 'Total Nota', 'Dibayar', 'Sisa Tagihan']],
            body,
            foot: [['', 'TOTAL', '', '', '', '', formatRupiah(sumTot), formatRupiah(sumPaid), formatRupiah(sumRem)]],
            theme: 'grid',
            styles: { fontSize: 8, cellPadding: 2.2 },
            headStyles: { fillColor: [217, 119, 6], textColor: 255, fontStyle: 'bold' },
            footStyles: { fillColor: [255, 251, 235], textColor: [146, 64, 14], fontStyle: 'bold' },
            columnStyles: {
                0: { halign: 'center', cellWidth: 9 },
                2: { halign: 'center' },
                4: { halign: 'center' },
                5: { halign: 'center' },
                6: { halign: 'right' },
                7: { halign: 'right' },
                8: { halign: 'right' }
            }
        });

        doc.save(`Laporan_Piutang_RayaKitchen_${state.start_date}_sd_${state.end_date}.pdf`);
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

        document.getElementById('filter-type').addEventListener('change', (e) => {
            state.type = e.target.value;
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