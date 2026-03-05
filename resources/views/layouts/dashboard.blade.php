<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'PromptForge') }} — {{ config('app.name', 'PromptForge') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('PromptForger_2026.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Critical: sidebar collapse + mobile drawer (works without Alpine) --}}
    <style>
        /* Desktop: collapse to narrow strip */
        @media (min-width: 1024px) {
            #dashboard-app.sidebar-collapsed .dashboard-sidebar { width: 5rem !important; }
            #dashboard-app.sidebar-collapsed .dashboard-navbar-wrap { margin-left: 5rem !important; }
            #dashboard-app.sidebar-collapsed .dashboard-main-wrap { padding-left: 5rem !important; }
            #dashboard-app.sidebar-collapsed .sidebar-label { display: none !important; }
            #dashboard-app.sidebar-collapsed .sidebar-chevron-expanded { display: none !important; }
            #dashboard-app.sidebar-collapsed .sidebar-chevron-collapsed { display: block !important; }
        }
        /* Mobile: sidebar hidden off-screen by default */
        @media (max-width: 1023px) {
            .dashboard-sidebar { transform: translateX(-100%) !important; transition: transform 0.3s ease-in-out; }
            .sidebar-overlay { display: none !important; opacity: 0; transition: opacity 0.2s ease-out; }
            #dashboard-app.sidebar-mobile-open .dashboard-sidebar { transform: translateX(0) !important; }
            #dashboard-app.sidebar-mobile-open .sidebar-overlay { display: block !important; opacity: 1; }
        }
        @media (min-width: 1024px) {
            .sidebar-overlay { display: none !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 font-sans antialiased">
    <div id="dashboard-app" class="dashboard-app" x-data="{ sidebarOpen: false, sidebarExpanded: true }">
    {{-- Mobile overlay: show when sidebar open on mobile (vanilla JS + critical CSS above) --}}
    <div
        class="sidebar-overlay fixed inset-0 z-30 bg-slate-900/50"
        data-sidebar-close
        aria-hidden="true"
    ></div>

    @include('partials.sidebar')

    {{-- Navbar in its own layer above sidebar so dropdown opens on top (margin so it doesn't cover sidebar) --}}
    <div class="dashboard-navbar-wrap relative z-50 transition-[margin] duration-300 ease-in-out lg:ml-64" :class="{ 'lg:ml-20': !sidebarExpanded }">
        @include('partials.navbar', ['header' => $header ?? 'Dashboard'])
    </div>

    <div class="dashboard-main-wrap relative z-10 transition-[padding] duration-300 ease-in-out lg:pl-64" :class="{ 'lg:pl-20': !sidebarExpanded }">

        <main class="p-4 sm:p-6">
            {{ $slot }}
        </main>

        <footer class="border-t border-slate-200 bg-white px-4 py-3 text-center text-xs text-slate-500">
            Developed by <a href="https://github.com/ShioriiCodes" target="_blank" rel="noopener noreferrer" class="font-medium text-brand-blue hover:text-brand-blue-dark">Kent Daniel E. Dulman</a>
            · <a href="https://www.facebook.com/Lustrousity" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-brand-blue">Facebook</a>
            · <a href="https://www.instagram.com/ctrlaltdeefeat/" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-brand-blue">Instagram</a>
            · <a href="mailto:kenzunknowntv@gmail.com" class="text-slate-400 hover:text-brand-blue">Email</a>
        </footer>
    </div>
    </div>

    {{-- Inline fallback: sidebar toggle works when compiled app.js does not load (e.g. shared hosting) --}}
    <script>
(function () {
    function runSidebarToggle() {
        var app = document.getElementById('dashboard-app');
        var btn = document.getElementById('sidebarToggle');
        if (!app || !btn) return;
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            app.classList.toggle('sidebar-collapsed');
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runSidebarToggle);
    } else {
        runSidebarToggle();
    }
})();
    </script>
</body>
</html>
