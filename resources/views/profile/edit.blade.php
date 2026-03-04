<x-dashboard-layout>
    <x-slot name="header">{{ __('Profile') }}</x-slot>

    <div class="max-w-2xl space-y-6">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @include('profile.partials.update-profile-information-form')
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @include('profile.partials.update-password-form')
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-dashboard-layout>
