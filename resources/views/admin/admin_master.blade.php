<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="app-url" content="{{ url('/') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin - Raya Kitchen')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Phosphor Icons (Vektor Profesional) -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        admin: {
                            sideBg: '#9368B7',
                            sideHover: '#A57BCB',
                            sideActive: '#B38CDA',

                            // Palet Navbar & Background
                            navBg: '#E8D5F6',
                            bg: '#F5F2F8',

                            // Aksen & Teks
                            accent: '#E4CCFF',
                            textMain: '#2D2A32',
                            textMuted: '#716E77',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    @yield('css')
</head>
<body class="bg-admin-bg text-admin-textMain font-sans antialiased overflow-hidden selection:bg-admin-sideHover selection:text-white">

    <div class="flex h-screen overflow-hidden">

        <!-- Mobile Backdrop -->
        <div id="sidebar-backdrop" class="fixed inset-0 bg-admin-sideBg/45 z-40 lg:hidden hidden"></div>

        <!-- Sidebar Component -->
        @include('admin.layout.sidebar')

        <!-- Main Workspace -->
        <div class="relative flex flex-col flex-1 min-w-0 overflow-y-auto overflow-x-hidden hide-scrollbar" id="main-content">

            <!-- Navbar Component -->
            @include('admin.layout.navbar')

            <!-- Global AJAX Loader -->
            <div id="global-loader" class="sticky top-[96px] lg:top-[104px] left-0 w-full h-1 z-40 hidden">
                <div class="h-full bg-admin-sideActive w-full origin-left scale-x-0" id="loader-bar"></div>
            </div>

            <!-- Injected Content -->
            <main class="w-full px-4 sm:px-6 lg:px-8 py-6 lg:py-8 max-w-[1440px] mx-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        $(function() {
            $('main [id*="modal"], main .fixed.inset-0').appendTo('body').css('z-index', '9999');

            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const STORAGE_KEY = 'rk_admin_sidebar_hidden';

            let isMobileOpen = false;
            let isDesktopHidden = localStorage.getItem(STORAGE_KEY) === '1';

            function applyDesktopSidebar() {
                if (!sidebar) return;
                sidebar.classList.toggle('is-hidden-desktop', isDesktopHidden);
            }

            function setMobileSidebar(open) {
                isMobileOpen = Boolean(open);
                if (!sidebar || !backdrop) return;
                sidebar.classList.toggle('-translate-x-full', !isMobileOpen);
                backdrop.classList.toggle('hidden', !isMobileOpen);
            }

            if (window.innerWidth >= 1024 && isDesktopHidden) {
                applyDesktopSidebar();
            }

            $(document).on('click', '#btn-toggle-sidebar-desktop', function() {
                isDesktopHidden = !isDesktopHidden;
                localStorage.setItem(STORAGE_KEY, isDesktopHidden ? '1' : '0');
                applyDesktopSidebar();
            });

            $(document).on('click', '#btn-hamburger', function() {
                setMobileSidebar(true);
            });

            $(document).on('click', '#btn-close-sidebar, #sidebar-backdrop', function() {
                setMobileSidebar(false);
            });

            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && isMobileOpen) {
                    setMobileSidebar(false);
                }
            });

            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });

            $(document).ajaxStart(function() {
                $('#global-loader').removeClass('hidden');
                $('#loader-bar').css('transform', 'scaleX(0.7)');
            }).ajaxStop(function() {
                $('#loader-bar').css('transform', 'scaleX(1)');
                setTimeout(() => {
                    $('#global-loader').addClass('hidden');
                    $('#loader-bar').css('transform', 'scaleX(0)');
                }, 200);
            });
        });
    </script>

    @stack('script')
</body>
</html>
