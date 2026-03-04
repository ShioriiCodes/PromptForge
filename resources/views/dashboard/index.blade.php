<x-dashboard-layout>
    <x-slot name="header">Dashboard</x-slot>

    <div class="space-y-6">
        @if($creditsRemaining <= 3 && $creditsRemaining >= 0)
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-amber-800">
            <p class="font-medium">You are running low on credits.</p>
            <p class="mt-1 text-sm">You have {{ $creditsRemaining }} {{ Str::plural('credit', $creditsRemaining) }} remaining. <a href="{{ route('billing.index') }}" class="font-medium underline hover:no-underline">View billing</a></p>
        </div>
        @endif

        {{-- Stats grid: all four widgets as equal cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-4">
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Generations</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalGenerations }}</p>
            </div>
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Credits Remaining</p>
                <p class="mt-2 text-3xl font-bold text-brand-blue">{{ $creditsRemaining }}</p>
            </div>
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Credits Used</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $creditsUsed }}</p>
            </div>
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Most Used Tool</p>
                <p class="mt-2 text-xl font-semibold capitalize text-slate-900">{{ $mostUsedTool ?? '—' }}</p>
            </div>
        </div>

        {{-- Chart: generations by tool --}}
        @if($toolCounts->isNotEmpty())
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Generations by Tool</h2>
            <div class="mt-4 flex flex-wrap gap-4">
                @foreach($toolCounts as $row)
                    <div class="flex items-center gap-2 rounded-xl bg-slate-100 px-4 py-2">
                        <span class="font-medium capitalize text-slate-700">{{ $row->tool }}</span>
                        <span class="rounded-full bg-brand-blue-light px-2.5 py-0.5 text-sm font-semibold text-brand-blue-dark">{{ $row->count }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 h-8 overflow-hidden rounded-xl bg-slate-100">
                @php $max = $toolCounts->max('count') ?: 1; @endphp
                <div class="flex h-full">
                    @foreach($toolCounts as $row)
                        <div
                            class="bg-brand-blue transition-all"
                            style="width: {{ ($row->count / $max) * 100 }}%"
                            title="{{ $row->tool }}: {{ $row->count }}"
                        ></div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- Recent Generations: full card with header --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 bg-slate-50/50 px-6 py-4">
                <h2 class="text-lg font-semibold text-slate-900">Recent Generations</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentGenerations as $gen)
                    <div class="px-6 py-4">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0 flex-1">
                                <p class="font-medium capitalize text-slate-900">{{ $gen->tool }}</p>
                                <p class="mt-0.5 truncate text-sm text-slate-500">{{ Str::limit($gen->prompt, 80) }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $gen->created_at->diffForHumans() }}</p>
                            </div>
                            <a href="{{ route('history.index') }}" class="shrink-0 text-sm font-medium text-brand-blue hover:underline">View</a>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-10 text-center text-slate-500">
                        <p>No generations yet.</p>
                        <a href="{{ route('ai-tools.index') }}" class="mt-2 inline-block font-medium text-brand-blue hover:text-brand-blue-dark">Try an AI tool</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-dashboard-layout>
