{{-- Sidebar: responsive (drawer on mobile), Billing, icons, active state --}}
<aside
    id="sidebar"
    class="dashboard-sidebar fixed left-0 top-0 z-40 h-screen w-64 -translate-x-full border-r border-slate-700 bg-slate-900 text-white shadow-xl transition-all duration-300 ease-in-out lg:translate-x-0"
    :class="[sidebarExpanded ? 'lg:w-64' : 'lg:w-20']"
    aria-label="Sidebar"
    style="color-scheme: dark;"
>
    <div class="flex h-16 items-center justify-between border-b border-slate-700/80 px-4">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 overflow-hidden">
            <img src="{{ asset('PromptForger_2026.png') }}" alt="PromptForge" class="h-9 w-9 shrink-0 object-contain" />
            <span class="sidebar-label whitespace-nowrap text-base font-semibold text-slate-100" x-show="sidebarExpanded" x-transition>PromptForge</span>
        </a>
        <div class="flex items-center gap-1">
            <button
                type="button"
                data-sidebar-close
                class="rounded-lg p-2 text-slate-400 hover:bg-slate-700/80 hover:text-white lg:hidden"
                aria-label="Close sidebar"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <button
                type="button"
                id="sidebarToggle"
                data-sidebar-toggle
                @click.stop="sidebarExpanded = !sidebarExpanded"
                class="relative z-50 hidden shrink-0 rounded-lg p-2.5 text-slate-400 hover:bg-slate-700/80 hover:text-white focus:outline-none focus:ring-2 focus:ring-slate-500 lg:block"
                aria-label="Toggle sidebar"
            >
                <svg class="sidebar-chevron-expanded h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="sidebarExpanded">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
                <svg class="sidebar-chevron-collapsed h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!sidebarExpanded" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>

    <nav class="flex flex-col gap-1 p-3">
        <a
            href="{{ route('dashboard') }}"
            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-slate-700/80 hover:text-white {{ request()->routeIs('dashboard') ? 'bg-slate-700/90 text-white' : '' }}"
        >
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
            <span class="sidebar-label" x-show="sidebarExpanded" x-transition>Dashboard</span>
        </a>
        <a
            href="{{ route('ai-tools.index') }}"
            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-slate-700/80 hover:text-white {{ request()->routeIs('ai-tools.*') ? 'bg-slate-700/90 text-white' : '' }}"
        >
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
            </svg>
            <span class="sidebar-label" x-show="sidebarExpanded" x-transition>AI Tools</span>
        </a>
        <a
            href="{{ route('history.index') }}"
            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-slate-700/80 hover:text-white {{ request()->routeIs('history.*') ? 'bg-slate-700/90 text-white' : '' }}"
        >
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="sidebar-label" x-show="sidebarExpanded" x-transition>History</span>
        </a>
        <a
            href="{{ route('templates.index') }}"
            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-slate-700/80 hover:text-white {{ request()->routeIs('templates.*') ? 'bg-slate-700/90 text-white' : '' }}"
        >
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
            </svg>
            <span class="sidebar-label" x-show="sidebarExpanded" x-transition>Templates</span>
        </a>
        <a
            href="{{ route('billing.index') }}"
            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-slate-700/80 hover:text-white {{ request()->routeIs('billing.*') ? 'bg-slate-700/90 text-white' : '' }}"
        >
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            <span class="sidebar-label" x-show="sidebarExpanded" x-transition>Billing</span>
        </a>
        <a
            href="{{ route('profile.edit') }}"
            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-slate-700/80 hover:text-white {{ request()->routeIs('profile.*') ? 'bg-slate-700/90 text-white' : '' }}"
        >
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="sidebar-label" x-show="sidebarExpanded" x-transition>Settings</span>
        </a>
    </nav>
</aside>
