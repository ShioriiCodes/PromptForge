<x-dashboard-layout>
    <x-slot name="header">History</x-slot>

    <div class="space-y-4">
        <p class="text-slate-600">Your previous AI generations.</p>

        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="divide-y divide-slate-100">
                @forelse($generations as $gen)
                    <div class="px-6 py-4">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0 flex-1">
                                <p class="font-medium capitalize text-slate-900">{{ $gen->tool }}</p>
                                <p class="mt-1 text-sm text-slate-600">{{ Str::limit($gen->prompt, 120) }}</p>
                                <p class="mt-2 text-xs text-slate-400">{{ $gen->created_at->format('M j, Y g:i A') }}</p>
                            </div>
                        </div>
                        <div class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-700">
                            {{ Str::limit($gen->result, 300) }}
                            @if(strlen($gen->result) > 300)
                                <span class="text-slate-400">…</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-12 text-center text-slate-500">
                        <p>No generations yet.</p>
                        <a href="{{ route('ai-tools.index') }}" class="mt-2 inline-block text-brand-blue hover:underline">Create your first</a>
                    </div>
                @endforelse
            </div>
        </div>

        @if($generations->hasPages())
            <div class="flex justify-center">
                {{ $generations->links() }}
            </div>
        @endif
    </div>
</x-dashboard-layout>
