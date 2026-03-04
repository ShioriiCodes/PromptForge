<x-dashboard-layout>
    <x-slot name="header">AI Tools</x-slot>

    <div class="mb-6">
        <p class="text-slate-600">Choose a tool to generate content with AI.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-2">
        @foreach($tools as $key => $tool)
            <a
                href="{{ route('ai-tools.show', $key) }}"
                class="group flex flex-col rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-brand-blue/30 hover:shadow-md"
            >
                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-lg bg-brand-blue-light text-brand-blue group-hover:bg-brand-blue/20">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">{{ $tool['name'] }}</h3>
                <p class="mt-1 text-sm text-slate-500">{{ $tool['description'] }}</p>
                <span class="mt-3 text-sm font-medium text-brand-blue group-hover:underline">Open →</span>
            </a>
        @endforeach
    </div>
</x-dashboard-layout>
