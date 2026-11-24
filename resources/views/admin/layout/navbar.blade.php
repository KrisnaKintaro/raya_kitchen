<header class="sticky top-0 z-30 w-full bg-admin-navBg border-b border-admin-sideBg/15 shadow-[0_3px_10px_rgba(147,104,183,0.1)] h-[96px] lg:h-[104px] flex items-center justify-between px-5 sm:px-6 lg:px-8">
    <!-- Bagian Kiri: Control & Konteks Halaman -->
    <div class="flex items-center gap-4 min-w-0">
        <!-- Toggle Sidebar (Mobile / Tablet) -->
        <button id="btn-hamburger" type="button" aria-label="Buka Menu Sidebar" class="lg:hidden w-12 h-12 flex items-center justify-center text-admin-sideBg bg-white rounded-2xl shadow-sm border border-white/80 focus-visible:outline-none shrink-0">
            <i class="ph ph-list text-2xl"></i>
        </button>

        <!-- Toggle Sidebar Show / Hide (Desktop) -->
        <button id="btn-toggle-sidebar-desktop" type="button" aria-label="Tampilkan atau Sembunyikan Sidebar" title="Show / Hide Sidebar" class="hidden lg:flex w-12 h-12 items-center justify-center text-admin-sideBg bg-white rounded-2xl shadow-sm border border-white/80 focus-visible:outline-none shrink-0">
            <i id="icon-sidebar-toggle" class="ph ph-sidebar-simple text-2xl"></i>
        </button>

        <!-- Dinamis Title -->
        <h1 class="font-black text-2xl lg:text-[28px] text-admin-textMain tracking-tight truncate">
            @yield('header_title', 'Dashboard')
        </h1>
    </div>

    <!-- Bagian Kanan: Global Action & Profil -->
    <div class="flex items-center gap-4 sm:gap-5 relative z-[100] shrink-0">

        <!-- Quick Action: Ke Toko -->
        <a href="/" target="_blank" class="hidden sm:flex items-center gap-2.5 h-12 lg:h-13 px-5 rounded-2xl text-sm font-black text-admin-sideBg bg-white shadow-sm border border-white/80">
            <i class="ph ph-storefront text-xl"></i>
            <span>Lihat Web Toko</span>
        </a>

        <!-- Pembatas Vertikal -->
        <div class="h-8 w-[1.5px] bg-admin-sideBg/20 hidden sm:block"></div>

        <!-- Profil Dropdown (Murni Hover CSS) -->
        <div class="relative group">
            <!-- Pemicu Hover -->
            <button type="button" class="flex items-center gap-3.5 h-14 lg:h-15 py-2 px-3 sm:pr-4 bg-white/85 border border-white rounded-2xl shadow-sm focus-visible:outline-none cursor-default">
                <div class="w-10 h-10 lg:w-11 lg:h-11 rounded-xl bg-admin-sideBg text-white flex items-center justify-center font-black border border-admin-accent/30 text-lg shrink-0">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="hidden md:flex flex-col items-start text-left">
                    <span class="text-sm lg:text-base font-black text-admin-textMain leading-tight">{{ auth()->user()->name ?? 'Administrator' }}</span>
                    <span class="text-[11px] font-bold text-admin-textMuted mt-0.5 uppercase tracking-[0.1em]">Superadmin</span>
                </div>
                <i class="ph ph-caret-down text-admin-sideBg text-base ml-1 hidden md:block"></i>
            </button>

            <!-- Dropdown Konten -->
            <div class="absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-[0_14px_28px_-6px_rgba(147,104,183,0.2)] py-3 invisible opacity-0 group-hover:visible group-hover:opacity-100 border border-admin-sideBg/10 origin-top-right">

                <!-- Info User (Tampil hanya di mobile) -->
                <div class="px-4 pb-3 border-b border-gray-100 mb-2 md:hidden">
                    <span class="block text-sm font-black text-admin-textMain">{{ auth()->user()->name ?? 'Administrator' }}</span>
                    <span class="block text-[11px] font-bold text-admin-textMuted mt-0.5 uppercase tracking-wider">Superadmin</span>
                </div>

                <form action="{{ url('api/auth/admin/logout') }}" method="POST" onsubmit="localStorage.removeItem('admin_token')" class="m-0 px-2">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-3 rounded-xl text-sm font-black text-red-500 hover:text-red-600 hover:bg-red-50 flex items-center gap-2.5">
                        <i class="ph ph-sign-out text-xl"></i>
                        <span>Keluar Sistem</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
