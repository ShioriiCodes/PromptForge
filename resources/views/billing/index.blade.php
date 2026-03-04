<x-dashboard-layout>
    <x-slot name="header">Billing</x-slot>

    <div class="space-y-6">
        <p class="text-slate-600">Manage your credits and billing.</p>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Credits Remaining</p>
                <p class="mt-1 text-3xl font-bold text-slate-900">{{ $creditsRemaining }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Credits Used</p>
                <p class="mt-1 text-3xl font-bold text-slate-900">{{ $creditsUsed }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Credits</p>
                <p class="mt-1 text-3xl font-bold text-slate-900">{{ $credit->total_credits }}</p>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Credit usage</h2>
            <p class="mt-2 text-sm text-slate-600">Each AI generation uses 1 credit. Purchase more credits or upgrade your plan when you run low.</p>
        </div>
    </div>
</x-dashboard-layout>
