<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Sign in' }} — {{ config('app.name', 'PromptForge') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('PromptForger_2026.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans text-slate-900 antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">
        {{-- Left: branding (hidden on small screens, visible lg+) --}}
        <div class="hidden flex-col justify-between bg-slate-900 p-10 text-white lg:flex lg:flex-[1.6] xl:p-16">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <img src="{{ asset('PromptForger_2026.png') }}" alt="PromptForge" class="h-10 w-auto" />
                <span class="text-xl font-semibold">PromptForge</span>
            </a>
            <div>
                <h2 class="text-2xl font-bold leading-tight xl:text-3xl">
                    AI-powered content generation for your business.
                </h2>
                <p class="mt-4 max-w-md text-slate-400">
                    Create blog posts, product descriptions, social captions, and emails in seconds with AI.
                </p>
            </div>
            <p class="text-sm text-slate-500">
                © {{ date('Y') }} {{ config('app.name') }}
            </p>
            <p class="mt-2 text-xs text-slate-600">
                Developed by <a href="https://github.com/ShioriiCodes" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-white transition underline">Kent Daniel E. Dulman</a>
            </p>
        </div>

        {{-- Right: form card --}}
        <div class="flex flex-1 flex-col justify-center bg-slate-50 px-4 py-10 sm:px-6 lg:flex-[1] lg:px-16 xl:px-20">
            <div class="mx-auto w-full max-w-md sm:max-w-lg lg:max-w-xl">
                <div class="rounded-2xl border border-slate-200 bg-white px-8 py-10 shadow-lg sm:px-10 sm:py-12">
                    {{ $slot }}
                </div>
                <p class="mt-8 text-center text-sm text-slate-500">
                    <a href="{{ url('/') }}" class="font-medium text-brand-blue hover:text-brand-blue-dark">← Back to home</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
