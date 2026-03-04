<x-dashboard-layout>
    <x-slot name="header">Edit Template</x-slot>

    <div class="mx-auto max-w-2xl">
        <form action="{{ route('templates.update', $template) }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $template->name) }}"
                    required
                    class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-blue focus:ring-brand-blue"
                />
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="body" class="block text-sm font-medium text-slate-700">Prompt body</label>
                <textarea
                    id="body"
                    name="body"
                    rows="5"
                    required
                    class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-blue focus:ring-brand-blue"
                >{{ old('body', $template->body) }}</textarea>
                @error('body')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tool" class="block text-sm font-medium text-slate-700">Tool (optional)</label>
                <select
                    id="tool"
                    name="tool"
                    class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-blue focus:ring-brand-blue"
                >
                    <option value="">All tools</option>
                    @foreach($tools as $key => $t)
                        <option value="{{ $key }}" {{ old('tool', $template->tool) === $key ? 'selected' : '' }}>{{ $t['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="inline-flex items-center">
                    <input type="hidden" name="is_active" value="0">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $template->is_active) ? 'checked' : '' }}
                        class="rounded border-slate-300 text-brand-blue focus:ring-brand-blue"
                    />
                    <span class="ml-2 text-sm text-slate-700">Active</span>
                </label>
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="rounded-lg bg-brand-blue px-4 py-2 font-medium text-white shadow-sm hover:bg-brand-blue-dark"
                >
                    Update Template
                </button>
                <a href="{{ route('templates.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 font-medium text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-dashboard-layout>
