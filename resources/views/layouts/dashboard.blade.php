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
</head>
<body class="min-h-screen bg-slate-50 font-sans antialiased" x-data="{ sidebarOpen: false, sidebarExpanded: true }">
    {{-- Mobile overlay --}}
    <div
        x-show="sidebarOpen"
        x-transition:enter="transition-opacity ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"
        aria-hidden="true"
    ></div>

    @include('partials.sidebar')

    <div class="transition-[padding] duration-300 ease-in-out lg:pl-64" :class="{ 'lg:pl-20': !sidebarExpanded }">
        @include('partials.navbar', ['header' => $header ?? 'Dashboard'])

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
</body>
</html>
