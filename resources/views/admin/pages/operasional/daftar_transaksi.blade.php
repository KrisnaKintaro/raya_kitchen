@extends('admin.admin_master')

@section('title', 'Daftar Transaksi - Raya Kitchen')
@section('header_title', 'Daftar Transaksi')

@section('content')
<div class="space-y-5">

    <!-- Toast Notification (di atas z-index 9999 modal dari admin_master) -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-[10050] flex flex-col gap-2 pointer-events-none"></div>

    <!-- Bar 1: Status Tabs -->
    <div class="bg-white rounded-2xl border border-admin-sideBg/10 shadow-sm p-2">
        <div id="status-tabs" class="flex items-center gap-1.5 overflow-x-auto hide-scrollbar">
            @php
                $tabs = [
                    ['key' => 'all', 'label' => 'Semua'],
                    ['key' => 'pending', 'label' => 'Pending'],
                    ['key' => 'diproses', 'label' => 'Diproses'],
                    ['key' => 'siap_diambil', 'label' => 'Siap Diambil/Kirim'],
                    ['key' => 'selesai', 'label' => 'Selesai'],
                    ['key' => 'dibatalkan', 'label' => 'Dibatalkan'],
                ];
            @endphp
            @foreach ($tabs as $tab)
                <button
                    type="button"
                    data-status="{{ $tab['key'] }}"
                    class="tab-status-btn shrink-0 flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold transition-colors {{ $tab['key'] === 'all' ? 'bg-admin-sideBg text-white' : 'text-admin-textMuted hover:bg-gray-100 hover:text-admin-textMain' }}"
                >
                    <span>{{ $tab['label'] }}</span>
                    <span
                        id="count-{{ $tab['key'] }}"
                        class="inline-flex items-center justify-center min-w-[22px] h-5 px-1.5 rounded-full text-[11px] font-black {{ $tab['key'] === 'all' ? 'bg-white/20 text-white' : 'bg-gray-100 text-admin-textMain' }}"
                    >0</span>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Bar 2: Search, Filter & Refresh -->
    <div class="bg-white rounded-2xl border border-admin-sideBg/10 shadow-sm p-4">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <!-- Search -->
            <div class="md:col-span-5 relative">
                <i class="ph ph-magnifying-glass text-lg text-admin-textMuted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input
                    id="filter-search"
                    type="text"
                    placeholder="Cari No. Order, nama pelanggan, WA, atau produk..."
                    class="w-full h-11 pl-10 pr-4 rounded-xl border border-gray-200 text-sm font-medium text-admin-textMain placeholder:text-gray-400 focus:outline-none focus:border-admin-sideBg"
                >
            </div>

            <!-- Filter Sumber -->
            <div class="md:col-span-2">
                <select id="filter-source" class="w-full h-11 px-3.5 rounded-xl border border-gray-200 text-sm font-bold text-admin-textMain bg-white focus:outline-none focus:border-admin-sideBg">
                    <option value="all">Semua Sumber</option>
                    <option value="web">Web</option>
                    <option value="whatsapp">WhatsApp</option>
                </select>
            </div>

            <!-- Filter Pembayaran -->
            <div class="md:col-span-3">
                <select id="filter-payment" class="w-full h-11 px-3.5 rounded-xl border border-gray-200 text-sm font-bold text-admin-textMain bg-white focus:outline-none focus:border-admin-sideBg">
                    <option value="all">Semua Status Bayar</option>
                    <option value="paid_full">Lunas</option>
                    <option value="paid_dp">DP (Belum Lunas)</option>
                    <option value="unpaid">Belum Bayar</option>
                    <option value="failed">Gagal / Batal</option>
                </select>
            </div>

            <!-- Refresh -->
            <div class="md:col-span-2 flex justify-end">
                <button
                    id="btn-refresh"
                    type="button"
                    class="w-full md:w-auto h-11 px-4 rounded-xl bg-admin-sideBg/10 hover:bg-admin-sideBg/15 text-admin-sideBg font-black text-sm flex items-center justify-center gap-2"
                >
                    <i id="icon-refresh" class="ph ph-arrows-clockwise text-lg"></i>
                    <span>Refresh</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Bar 3: Data Table -->
    <div class="bg-white rounded-2xl border border-admin-sideBg/10 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/90 border-b border-gray-100 text-[11px] font-black uppercase tracking-wider text-admin-textMuted">
                        <th class="py-3.5 px-4">Order & Waktu</th>
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4">Pengiriman & Jadwal</th>
                        <th class="py-3.5 px-4">Pembayaran</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="orders-tbody" class="divide-y divide-gray-100 text-sm">
                    <tr>
                        <td colspan="6" class="py-12 text-center text-admin-textMuted font-semibold">
                            Memuat data transaksi...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        <div class="px-4 py-3.5 border-t border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-xs font-bold text-admin-textMuted">
                <span id="pagination-info">Menampilkan 0 data</span>
                <span class="text-gray-300">|</span>
                <label for="per-page" class="sr-only">Baris per halaman</label>
                <select id="per-page" class="h-8 px-2 rounded-lg border border-gray-200 bg-white text-xs font-bold text-admin-textMain focus:outline-none">
                    <option value="10" selected>10 / hal</option>
                    <option value="25">25 / hal</option>
                    <option value="50">50 / hal</option>
                </select>
            </div>
            <div id="pagination-controls" class="flex items-center gap-1.5"></div>
        </div>
    </div>
</div>

<!-- MODAL: DETAIL TRANSAKSI -->
<div id="modal-detail" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-900/50">
    <div class="bg-white w-full max-w-3xl max-h-[90vh] rounded-2xl shadow-xl border border-gray-100 flex flex-col overflow-hidden">
        <!-- Header Modal -->
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/70 shrink-0">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 id="detail-order-number" class="text-lg font-black text-admin-textMain">#-</h2>
                    <span id="detail-status-badge"></span>
                </div>
                <p id="detail-created-at" class="text-xs font-semibold text-admin-textMuted mt-0.5">-</p>
            </div>
            <button type="button" onclick="closeDetailModal()" class="w-9 h-9 rounded-xl flex items-center justify-center text-gray-500 hover:bg-gray-200/70">
                <i class="ph ph-x text-xl"></i>
            </button>
        </div>

        <!-- Body Modal -->
        <div id="detail-body" class="p-6 overflow-y-auto space-y-5 text-sm"></div>

        <!-- Footer Aksi Modal -->
        <div id="detail-footer" class="px-6 py-4 border-t border-gray-100 bg-gray-50/70 flex flex-wrap items-center justify-between gap-3 shrink-0"></div>
    </div>
</div>

<!-- MODAL: BATALKAN PESANAN -->
<div id="modal-cancel" class="fixed inset-0 z-[110] hidden items-center justify-center p-4 bg-slate-900/55">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-base font-black text-admin-textMain">Batalkan Pesanan</h3>
            <button type="button" onclick="closeCancelModal()" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-500 hover:bg-gray-100">
                <i class="ph ph-x text-lg"></i>
            </button>
        </div>
        <form id="form-cancel-order" class="p-5 space-y-4">
            <input type="hidden" id="cancel-order-number">
            <div id="cancel-refund-warning" class="hidden p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs font-semibold text-amber-800">
                Pesanan ini sudah memiliki pembayaran masuk. Setelah dibatalkan, sistem otomatis mengirim notifikasi permintaan nomor rekening refund ke pelanggan dan memindahkannya ke menu <strong>Batal & Refund</strong>.
            </div>
            <div>
                <label for="cancel-reason" class="block text-xs font-black uppercase tracking-wider text-admin-textMuted mb-1.5">
                    Alasan Pembatalan
                </label>
                <textarea
                    id="cancel-reason"
                    rows="3"
                    required
                    placeholder="Contoh: Stok bahan baku utama habis / kendala operasional dapur."
                    class="w-full p-3 rounded-xl border border-gray-200 text-sm font-medium text-admin-textMain focus:outline-none focus:border-red-400"
                ></textarea>
            </div>
            <div class="flex items-center justify-end gap-2 pt-1">
                <button type="button" onclick="closeCancelModal()" class="px-4 py-2.5 rounded-xl text-sm font-bold text-gray-600 hover:bg-gray-100">
                    Batal
                </button>
                <button id="btn-submit-cancel" type="submit" class="px-4 py-2.5 rounded-xl text-sm font-black bg-red-600 hover:bg-red-700 text-white">
                    Konfirmasi Batalkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: LIGHTBOX PREVIEW FOTO -->
<div id="modal-lightbox" class="fixed inset-0 z-[120] hidden items-center justify-center p-4 bg-slate-950/85">
    <div class="relative max-w-4xl w-full flex flex-col items-center gap-3">
        <div class="w-full flex items-center justify-between text-white">
            <span id="lightbox-caption" class="text-sm font-black tracking-wide">Preview Foto</span>
            <button type="button" onclick="closeLightbox()" class="w-9 h-9 rounded-xl bg-white/15 hover:bg-white/25 flex items-center justify-center text-white">
                <i class="ph ph-x text-xl"></i>
            </button>
        </div>
        <img id="lightbox-img" src="" alt="Preview Bukti" class="max-h-[82vh] max-w-full rounded-2xl object-contain bg-black/30 shadow-2xl border border-white/10">
    </div>
</div>
@endsection

@push('script')
<script>
(() => {
    const state = {
        allOrders: [],
        filteredOrders: [],
        activeStatus: 'all',
        search: '',
        source: 'all',
        payment: 'all',
        page: 1,
        perPage: 10,
        activeOrderNumber: null,
        isLoading: false,
    };

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        const map = {
            '&': '&' + 'amp;',
            '<': '&' + 'lt;',
            '>': '&' + 'gt;',
            '"': '&' + 'quot;',
            "'": '&' + '#039;',
        };
        return String(str).replace(/[&<>"']/g, m => map[m]);
    }

    function formatRupiah(num) {
        const val = Number(num) || 0;
        return 'Rp ' + val.toLocaleString('id-ID');
    }

    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const colors = type === 'error'
            ? 'bg-red-600 text-white'
            : 'bg-slate-900 text-white';

        const el = document.createElement('div');
        el.className = `pointer-events-auto px-4 py-3 rounded-xl shadow-lg text-sm font-bold flex items-center gap-2.5 max-w-sm ${colors}`;
        el.innerHTML = `
            <i class="ph ${type === 'error' ? 'ph-warning-circle' : 'ph-check-circle'} text-lg shrink-0"></i>
            <span>${escapeHtml(message)}</span>
        `;
        container.appendChild(el);
        setTimeout(() => el.remove(), 3500);
    }

    function getStatusBadge(status) {
        const map = {
            pending:      { label: 'Pending', cls: 'bg-amber-100 text-amber-800 border-amber-200' },
            diproses:     { label: 'Diproses', cls: 'bg-blue-100 text-blue-800 border-blue-200' },
            siap_diambil: { label: 'Siap Diambil/Kirim', cls: 'bg-indigo-100 text-indigo-800 border-indigo-200' },
            selesai:      { label: 'Selesai', cls: 'bg-emerald-100 text-emerald-800 border-emerald-200' },
            dibatalkan:   { label: 'Dibatalkan', cls: 'bg-rose-100 text-rose-800 border-rose-200' },
        };
        const cfg = map[status] || { label: status || '-', cls: 'bg-gray-100 text-gray-700 border-gray-200' };
        return `<span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black border ${cfg.cls}">${escapeHtml(cfg.label)}</span>`;
    }

    function getPaymentBadge(pStatus, schemeLabel) {
        const map = {
            paid_full: { label: 'Lunas', cls: 'bg-emerald-50 text-emerald-700 border-emerald-200' },
            paid_dp:   { label: schemeLabel || 'DP 30%', cls: 'bg-amber-50 text-amber-700 border-amber-200' },
            unpaid:    { label: 'Belum Bayar', cls: 'bg-gray-100 text-gray-600 border-gray-200' },
            failed:    { label: 'Gagal / Batal', cls: 'bg-rose-50 text-rose-700 border-rose-200' },
        };
        const cfg = map[pStatus] || { label: pStatus || '-', cls: 'bg-gray-100 text-gray-600 border-gray-200' };
        return `<span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold border ${cfg.cls}">${escapeHtml(cfg.label)}</span>`;
    }

    async function fetchOrders() {
        if (state.isLoading) return;
        state.isLoading = true;
        const icon = document.getElementById('icon-refresh');
        if (icon) icon.classList.add('animate-spin');

        try {
            const res = await fetch('/api/admin/daftar-transaksi', {
                method: 'GET',
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json' },
            });
            const json = await res.json();
            if (!res.ok || json.status !== 'success') {
                throw new Error(json.message || 'Gagal memuat daftar transaksi.');
            }

            state.allOrders = json.data?.orders || [];
            updateCounts(json.data?.counts || {});
            applyFilters();

            if (state.activeOrderNumber) {
                const updated = state.allOrders.find(o => o.order_number === state.activeOrderNumber);
                if (updated) renderDetailModal(updated);
            }
        } catch (err) {
            showToast(err.message || 'Terjadi kesalahan saat memuat data.', 'error');
            document.getElementById('orders-tbody').innerHTML = `
                <tr>
                    <td colspan="6" class="py-12 text-center text-red-500 font-bold">
                        Gagal memuat data transaksi. Silakan klik Refresh.
                    </td>
                </tr>
            `;
        } finally {
            state.isLoading = false;
            if (icon) icon.classList.remove('animate-spin');
        }
    }

    function updateCounts(counts) {
        const keys = ['all', 'pending', 'diproses', 'siap_diambil', 'selesai', 'dibatalkan'];
        keys.forEach(k => {
            const el = document.getElementById(`count-${k}`);
            if (el) el.textContent = counts[k] ?? 0;
        });
    }

    function applyFilters() {
        const q = state.search.trim().toLowerCase();

        state.filteredOrders = state.allOrders.filter(order => {
            if (state.activeStatus !== 'all' && order.status !== state.activeStatus) return false;
            if (state.source !== 'all' && (order.order_source || 'web') !== state.source) return false;
            if (state.payment !== 'all' && order.payment_status !== state.payment) return false;

            if (q) {
                const itemNames = (order.items || []).map(i => i.name).join(' ').toLowerCase();
                const haystack = [
                    order.order_number,
                    order.recipient_name,
                    order.recipient_whatsapp,
                    order.courier_name,
                    itemNames,
                ].join(' ').toLowerCase();
                if (!haystack.includes(q)) return false;
            }
            return true;
        });

        const totalPages = Math.max(1, Math.ceil(state.filteredOrders.length / state.perPage));
        if (state.page > totalPages) state.page = totalPages;

        renderTable();
        renderPagination();
    }

    function renderTable() {
        const tbody = document.getElementById('orders-tbody');
        if (!state.filteredOrders.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="py-14 text-center">
                        <div class="flex flex-col items-center justify-center text-admin-textMuted">
                            <i class="ph ph-clipboard-text text-4xl mb-2 opacity-40"></i>
                            <p class="font-bold text-sm">Tidak ada transaksi yang sesuai filter.</p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        const start = (state.page - 1) * state.perPage;
        const rows = state.filteredOrders.slice(start, start + state.perPage);

        tbody.innerHTML = rows.map(order => {
            const isWa = order.order_source === 'whatsapp';
            const sourceBadge = isWa
                ? `<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase"><i class="ph ph-whatsapp-logo"></i>WA</span>`
                : `<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-black uppercase"><i class="ph ph-globe"></i>Web</span>`;

            const remainingHtml = (order.remaining_amount > 0 && order.status !== 'dibatalkan' && order.status !== 'selesai')
                ? `<div class="text-[11px] font-bold text-amber-700 mt-0.5">Sisa: ${formatRupiah(order.remaining_amount)}</div>`
                : '';

            const waBtn = order.wa_chat_url
                ? `<a href="${escapeHtml(order.wa_chat_url)}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 hover:underline mt-0.5"><i class="ph ph-whatsapp-logo"></i>${escapeHtml(order.recipient_whatsapp || '-')}</a>`
                : `<div class="text-xs text-admin-textMuted mt-0.5">${escapeHtml(order.recipient_whatsapp || '-')}</div>`;

            return `
                <tr class="hover:bg-gray-50/70 transition-colors">
                    <td class="py-3.5 px-4 align-top">
                        <div class="flex items-center gap-2">
                            <span class="font-black text-admin-textMain">#${escapeHtml(order.order_number)}</span>
                            ${sourceBadge}
                        </div>
                        <div class="text-xs font-medium text-admin-textMuted mt-1">${escapeHtml(order.created_at_formatted)}</div>
                        <div class="text-[11px] font-bold text-admin-sideBg mt-0.5">${order.items_count || 0} item</div>
                    </td>
                    <td class="py-3.5 px-4 align-top">
                        <div class="font-bold text-admin-textMain">${escapeHtml(order.recipient_name || '-')}</div>
                        ${waBtn}
                    </td>
                    <td class="py-3.5 px-4 align-top">
                        <div class="font-bold text-admin-textMain text-xs">${escapeHtml(order.courier_name)}</div>
                        <div class="text-xs text-admin-textMuted mt-0.5">${escapeHtml(order.schedule_text)}</div>
                    </td>
                    <td class="py-3.5 px-4 align-top">
                        <div class="font-black text-admin-textMain">${formatRupiah(order.total_amount)}</div>
                        <div class="mt-1">${getPaymentBadge(order.payment_status, order.payment_scheme_label)}</div>
                        ${remainingHtml}
                    </td>
                    <td class="py-3.5 px-4 align-top">
                        ${getStatusBadge(order.status)}
                    </td>
                    <td class="py-3.5 px-4 align-top text-right">
                        <button
                            type="button"
                            onclick="openDetailModal('${escapeHtml(order.order_number)}')"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-admin-sideBg text-white hover:opacity-90 text-xs font-black"
                        >
                            <i class="ph ph-eye text-sm"></i>
                            <span>Detail</span>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderPagination() {
        const total = state.filteredOrders.length;
        const totalPages = Math.max(1, Math.ceil(total / state.perPage));
        const start = total === 0 ? 0 : (state.page - 1) * state.perPage + 1;
        const end = Math.min(total, state.page * state.perPage);

        document.getElementById('pagination-info').textContent = `Menampilkan ${start}-${end} dari ${total} transaksi`;

        const controls = document.getElementById('pagination-controls');
        if (totalPages <= 1) {
            controls.innerHTML = '';
            return;
        }

        let html = `
            <button type="button" ${state.page <= 1 ? 'disabled' : ''} onclick="goToPage(${state.page - 1})"
                class="h-8 px-2.5 rounded-lg border border-gray-200 bg-white text-xs font-bold text-admin-textMain disabled:opacity-40">
                Prev
            </button>
        `;

        const maxVisible = 5;
        let startPage = Math.max(1, state.page - 2);
        let endPage = Math.min(totalPages, startPage + maxVisible - 1);
        if (endPage - startPage < maxVisible - 1) {
            startPage = Math.max(1, endPage - maxVisible + 1);
        }

        for (let p = startPage; p <= endPage; p++) {
            const active = p === state.page
                ? 'bg-admin-sideBg text-white border-admin-sideBg'
                : 'bg-white text-admin-textMain border-gray-200 hover:bg-gray-50';
            html += `<button type="button" onclick="goToPage(${p})" class="w-8 h-8 rounded-lg border text-xs font-black ${active}">${p}</button>`;
        }

        html += `
            <button type="button" ${state.page >= totalPages ? 'disabled' : ''} onclick="goToPage(${state.page + 1})"
                class="h-8 px-2.5 rounded-lg border border-gray-200 bg-white text-xs font-bold text-admin-textMain disabled:opacity-40">
                Next
            </button>
        `;

        controls.innerHTML = html;
    }

    function buildProofCard(title, url, iconClass) {
        return `
            <div class="rounded-xl border border-gray-200 bg-gray-50 overflow-hidden flex flex-col">
                <div class="px-3 py-2 border-b border-gray-200/80 bg-white flex items-center justify-between gap-2">
                    <span class="text-[11px] font-black text-admin-textMain flex items-center gap-1.5">
                        <i class="ph ${iconClass} text-sm text-admin-sideBg"></i>
                        <span>${escapeHtml(title)}</span>
                    </span>
                    <span class="text-[10px] font-bold text-admin-textMuted">Klik untuk perbesar</span>
                </div>
                <button
                    type="button"
                    onclick="openLightbox('${escapeHtml(url)}', '${escapeHtml(title)}')"
                    class="w-full h-44 bg-gray-100 flex items-center justify-center overflow-hidden group focus:outline-none"
                >
                    <img
                        src="${escapeHtml(url)}"
                        alt="${escapeHtml(title)}"
                        loading="lazy"
                        class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-200"
                    >
                </button>
            </div>
        `;
    }

    function renderDetailModal(order) {
        document.getElementById('detail-order-number').textContent = `#${order.order_number}`;
        document.getElementById('detail-status-badge').innerHTML = getStatusBadge(order.status);
        document.getElementById('detail-created-at').textContent = `Dibuat: ${order.created_at_formatted} • Sumber: ${(order.order_source || 'web').toUpperCase()}`;

        const itemsHtml = (order.items || []).map(item => `
            <tr class="border-b border-gray-100 last:border-0">
                <td class="py-2.5 pr-3 font-bold text-admin-textMain">${escapeHtml(item.name)}</td>
                <td class="py-2.5 px-2 text-center font-bold">${item.quantity}x</td>
                <td class="py-2.5 px-2 text-right text-admin-textMuted">${formatRupiah(item.price_at_order)}</td>
                <td class="py-2.5 pl-2 text-right font-black text-admin-textMain">${formatRupiah(item.subtotal)}</td>
            </tr>
        `).join('');

        // Tampilkan foto bukti langsung secara inline (tanpa buka tab baru)
        // Bukti pembayaran hanya ditampilkan untuk COD / DP 30% COD (bukan Transfer Lunas murni)
        const isTransferFull = order.payment_method === 'transfer'
            && order.payment_status === 'paid_full'
            && Number(order.dp_amount || 0) <= 0
            && Number(order.remaining_amount || 0) <= 0;

        const proofCards = [];
        if (order.arrival_proof_url) {
            proofCards.push(buildProofCard('Foto Bukti Pengiriman', order.arrival_proof_url, 'ph-package'));
        }
        if (order.payment_proof_url && !isTransferFull) {
            proofCards.push(buildProofCard('Foto Bukti Pembayaran (COD/DP)', order.payment_proof_url, 'ph-wallet'));
        }
        if (order.refund_proof_url) {
            proofCards.push(buildProofCard('Foto Bukti Refund', order.refund_proof_url, 'ph-arrow-u-up-left'));
        }

        const proofsSectionHtml = proofCards.length ? `
            <div>
                <div class="text-[11px] font-black uppercase tracking-wider text-admin-textMuted mb-2">Dokumentasi Bukti</div>
                <div class="grid grid-cols-1 ${proofCards.length > 1 ? 'sm:grid-cols-2' : ''} gap-3">
                    ${proofCards.join('')}
                </div>
            </div>
        ` : '';

        const cancelBox = order.status === 'dibatalkan' ? `
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 space-y-1">
                <div class="text-xs font-black uppercase text-rose-700">Informasi Pembatalan</div>
                <p class="text-sm font-semibold text-rose-900">${escapeHtml(order.cancellation_reason || 'Tidak ada alasan tercatat.')}</p>
                ${order.refund_status && order.refund_status !== 'none' ? `
                    <div class="text-xs font-bold text-rose-800 pt-1">
                        Status Refund: <span class="uppercase">${escapeHtml(order.refund_status)}</span>
                        ${order.refund_account_number ? ` • Rek: ${escapeHtml(order.refund_account_number)}` : ''}
                    </div>
                ` : ''}
            </div>
        ` : '';

        document.getElementById('detail-body').innerHTML = `
            ${cancelBox}

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-gray-50 border border-gray-100 space-y-1.5">
                    <div class="text-[11px] font-black uppercase tracking-wider text-admin-textMuted">Pelanggan & Alamat</div>
                    <div class="font-black text-admin-textMain">${escapeHtml(order.recipient_name || '-')}</div>
                    <div class="text-xs font-semibold text-admin-textMuted">${escapeHtml(order.recipient_whatsapp || '-')}</div>
                    <p class="text-xs text-admin-textMain leading-relaxed pt-1">${escapeHtml(order.shipping_address || '-')}</p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50 border border-gray-100 space-y-1.5">
                    <div class="text-[11px] font-black uppercase tracking-wider text-admin-textMuted">Pengiriman</div>
                    <div class="font-black text-admin-textMain">${escapeHtml(order.courier_name)} (${escapeHtml(order.shipping_service)})</div>
                    <div class="text-xs font-semibold text-admin-textMuted">${escapeHtml(order.schedule_label)}: <span class="text-admin-textMain">${escapeHtml(order.schedule_text)}</span></div>
                    ${order.tracking_number ? `<div class="text-xs font-bold text-admin-sideBg">Resi: ${escapeHtml(order.tracking_number)}</div>` : ''}
                </div>
            </div>

            <div>
                <div class="text-[11px] font-black uppercase tracking-wider text-admin-textMuted mb-2">Rincian Produk</div>
                <div class="border border-gray-100 rounded-xl overflow-hidden px-4">
                    <table class="w-full text-xs">
                        <tbody>${itemsHtml}</tbody>
                    </table>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-gray-50 border border-gray-100 space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-admin-textMuted font-semibold">Subtotal Produk</span>
                    <span class="font-bold text-admin-textMain">${formatRupiah(order.subtotal_items)}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-admin-textMuted font-semibold">Ongkos Kirim</span>
                    <span class="font-bold text-admin-textMain">${formatRupiah(order.shipping_cost)}</span>
                </div>
                <div class="flex justify-between border-t border-gray-200 pt-2 text-sm">
                    <span class="font-black text-admin-textMain">Total Tagihan</span>
                    <span class="font-black text-admin-sideBg">${formatRupiah(order.total_amount)}</span>
                </div>
                <div class="flex justify-between pt-1">
                    <span class="text-admin-textMuted font-semibold">Sudah Dibayar (${escapeHtml(order.payment_scheme_label)} • ${escapeHtml((order.payment_method || 'transfer').toUpperCase())})</span>
                    <span class="font-bold text-emerald-700">${formatRupiah(order.paid_amount)}</span>
                </div>
                ${order.remaining_amount > 0 ? `
                    <div class="flex justify-between">
                        <span class="text-amber-700 font-bold">Sisa Pelunasan</span>
                        <span class="font-black text-amber-700">${formatRupiah(order.remaining_amount)}</span>
                    </div>
                ` : ''}
            </div>

            ${proofsSectionHtml}
        `;

        const leftActions = [];
        if (order.nota_url) {
            leftActions.push(`<a href="${escapeHtml(order.nota_url)}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-black text-admin-textMain"><i class="ph ph-file-text text-sm"></i>Nota Digital</a>`);
        }
        if (order.wa_chat_url) {
            leftActions.push(`<a href="${escapeHtml(order.wa_chat_url)}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-xs font-black text-emerald-700"><i class="ph ph-whatsapp-logo text-sm"></i>Chat WA</a>`);
        }

        const rightActions = [];
        const isPaid = ['paid_dp', 'paid_full'].includes(order.payment_status);

        if (order.payment_status === 'paid_dp' && order.remaining_amount > 0 && order.status !== 'dibatalkan' && order.status !== 'selesai') {
            rightActions.push(`<button type="button" onclick="triggerStatusAction('${escapeHtml(order.order_number)}', 'remind_pelunasan')" class="px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-black">Ingatkan Pelunasan</button>`);
        }
        if (order.status === 'pending' && isPaid) {
            rightActions.push(`<button type="button" onclick="triggerStatusAction('${escapeHtml(order.order_number)}', 'diproses')" class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-black">Proses Pesanan</button>`);
        }
        if (order.status === 'diproses') {
            rightActions.push(`<button type="button" onclick="triggerStatusAction('${escapeHtml(order.order_number)}', 'siap_diambil')" class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black">Siap Diambil / Kirim</button>`);
        }
        if (['pending', 'diproses'].includes(order.status)) {
            rightActions.push(`<button type="button" onclick="openCancelModal('${escapeHtml(order.order_number)}')" class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-black">Batalkan</button>`);
        }

        document.getElementById('detail-footer').innerHTML = `
            <div class="flex flex-wrap items-center gap-2">${leftActions.join('')}</div>
            <div class="flex flex-wrap items-center gap-2">${rightActions.join('')}</div>
        `;
    }

    async function sendStatusUpdate(orderNumber, payload) {
        try {
            const res = await fetch(`/api/admin/daftar-transaksi/${encodeURIComponent(orderNumber)}/status`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (!res.ok || json.status !== 'success') {
                throw new Error(json.message || 'Gagal memperbarui status.');
            }

            showToast(json.message || 'Status berhasil diperbarui.');

            if (json.data && typeof json.data.pending_refund_count !== 'undefined') {
                window.dispatchEvent(new CustomEvent('refund:updated', {
                    detail: { pending_count: json.data.pending_refund_count }
                }));
            }

            await fetchOrders();
            return true;
        } catch (err) {
            showToast(err.message || 'Gagal memproses permintaan.', 'error');
            return false;
        }
    }

    window.goToPage = (p) => {
        state.page = p;
        renderTable();
        renderPagination();
    };

    window.openDetailModal = (orderNumber) => {
        const order = state.allOrders.find(o => o.order_number === orderNumber);
        if (!order) return;
        state.activeOrderNumber = orderNumber;
        renderDetailModal(order);
        const modal = document.getElementById('modal-detail');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    window.closeDetailModal = () => {
        state.activeOrderNumber = null;
        const modal = document.getElementById('modal-detail');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    window.triggerStatusAction = async (orderNumber, action) => {
        const labels = {
            diproses: 'Ubah status pesanan menjadi Sedang Diproses?',
            siap_diambil: 'Tandai pesanan Siap Diambil / Dikirim dan kirim notifikasi ke pelanggan?',
            remind_pelunasan: 'Kirim ulang pengingat pelunasan DP ke WhatsApp & Web pelanggan?',
        };
        if (!confirm(labels[action] || 'Lanjutkan aksi ini?')) return;
        await sendStatusUpdate(orderNumber, { action });
    };

    window.openCancelModal = (orderNumber) => {
        const order = state.allOrders.find(o => o.order_number === orderNumber);
        if (!order) return;

        document.getElementById('cancel-order-number').value = orderNumber;
        document.getElementById('cancel-reason').value = '';

        const isPaid = ['paid_dp', 'paid_full'].includes(order.payment_status) || (order.paid_amount > 0);
        document.getElementById('cancel-refund-warning').classList.toggle('hidden', !isPaid);

        const modal = document.getElementById('modal-cancel');
        modal.style.zIndex = '10010';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    window.closeCancelModal = () => {
        const modal = document.getElementById('modal-cancel');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    window.openLightbox = (url, caption) => {
        const modal = document.getElementById('modal-lightbox');
        const img = document.getElementById('lightbox-img');
        const cap = document.getElementById('lightbox-caption');
        if (!modal || !img) return;
        img.src = url;
        if (cap) cap.textContent = caption || 'Preview Foto';
        modal.style.zIndex = '10020';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    window.closeLightbox = () => {
        const modal = document.getElementById('modal-lightbox');
        const img = document.getElementById('lightbox-img');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        if (img) img.src = '';
    };

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.tab-status-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                state.activeStatus = btn.dataset.status;
                state.page = 1;

                document.querySelectorAll('.tab-status-btn').forEach(b => {
                    const isActive = b.dataset.status === state.activeStatus;
                    b.className = `tab-status-btn shrink-0 flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold transition-colors ${isActive ? 'bg-admin-sideBg text-white' : 'text-admin-textMuted hover:bg-gray-100 hover:text-admin-textMain'}`;
                    const badge = b.querySelector('span[id^="count-"]');
                    if (badge) {
                        badge.className = `inline-flex items-center justify-center min-w-[22px] h-5 px-1.5 rounded-full text-[11px] font-black ${isActive ? 'bg-white/20 text-white' : 'bg-gray-100 text-admin-textMain'}`;
                    }
                });

                applyFilters();
            });
        });

        document.getElementById('filter-search').addEventListener('input', (e) => {
            state.search = e.target.value;
            state.page = 1;
            applyFilters();
        });

        document.getElementById('filter-source').addEventListener('change', (e) => {
            state.source = e.target.value;
            state.page = 1;
            applyFilters();
        });

        document.getElementById('filter-payment').addEventListener('change', (e) => {
            state.payment = e.target.value;
            state.page = 1;
            applyFilters();
        });

        document.getElementById('per-page').addEventListener('change', (e) => {
            state.perPage = parseInt(e.target.value, 10) || 10;
            state.page = 1;
            applyFilters();
        });

        document.getElementById('btn-refresh').addEventListener('click', fetchOrders);

        // Tutup modal saat klik backdrop atau tekan Escape
        document.getElementById('modal-detail').addEventListener('click', (e) => {
            if (e.target.id === 'modal-detail') closeDetailModal();
        });

        document.getElementById('modal-cancel').addEventListener('click', (e) => {
            if (e.target.id === 'modal-cancel') closeCancelModal();
        });

        document.getElementById('modal-lightbox').addEventListener('click', (e) => {
            if (e.target.id === 'modal-lightbox') closeLightbox();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;
            const lightboxModal = document.getElementById('modal-lightbox');
            const cancelModal = document.getElementById('modal-cancel');
            const detailModal = document.getElementById('modal-detail');

            if (lightboxModal && !lightboxModal.classList.contains('hidden')) {
                closeLightbox();
            } else if (cancelModal && !cancelModal.classList.contains('hidden')) {
                closeCancelModal();
            } else if (detailModal && !detailModal.classList.contains('hidden')) {
                closeDetailModal();
            }
        });

        document.getElementById('form-cancel-order').addEventListener('submit', async (e) => {
            e.preventDefault();
            const orderNumber = document.getElementById('cancel-order-number').value;
            const reason = document.getElementById('cancel-reason').value.trim();
            const btn = document.getElementById('btn-submit-cancel');

            btn.disabled = true;
            btn.textContent = 'Memproses...';

            const ok = await sendStatusUpdate(orderNumber, {
                action: 'dibatalkan',
                cancellation_reason: reason,
            });

            btn.disabled = false;
            btn.textContent = 'Konfirmasi Batalkan';

            if (ok) closeCancelModal();
        });

        fetchOrders();
    });
})();
</script>
@endpush
