<x-dashboard-layout>
    <x-slot name="header">Templates</x-slot>

    <div class="flex items-center justify-between">
        <p class="text-slate-600">Manage prompt templates for AI tools.</p>
        <a
            href="{{ route('templates.create') }}"
            class="inline-flex items-center rounded-lg bg-brand-blue px-4 py-2 font-medium text-white shadow-sm hover:bg-brand-blue-dark"
        >
            New Template
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="divide-y divide-slate-100">
            @forelse($templates as $template)
                <div class="flex items-center justify-between px-6 py-4">
                    <div>
                        <p class="font-medium text-slate-900">{{ $template->name }}</p>
                        <p class="text-sm text-slate-500">{{ Str::limit($template->body, 100) }}</p>
                        <p class="mt-1 text-xs text-slate-400">
                            {{ $template->tool ? ucfirst($template->tool) : 'All tools' }}
                            @if(!$template->is_active)
                                <span class="text-amber-600">· Inactive</span>
                            @endif
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <a
                            href="{{ route('templates.edit', $template) }}"
                            class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
                        >
                            Edit
                        </a>
                        <form action="{{ route('templates.destroy', $template) }}" method="POST" onsubmit="return confirm('Delete this template?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-sm font-medium text-red-700 hover:bg-red-50">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-6 py-12 text-center text-slate-500">
                    <p>No templates yet.</p>
                    <a href="{{ route('templates.create') }}" class="mt-2 inline-block text-brand-blue hover:underline">Create one</a>
                </div>
            @endforelse
        </div>
    </div>
</x-dashboard-layout>
