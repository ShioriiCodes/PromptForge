<x-dashboard-layout>
    <x-slot name="header">New Template</x-slot>

    <div class="mx-auto max-w-2xl">
        <form action="{{ route('templates.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-blue focus:ring-brand-blue"
                />
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="body" class="block text-sm font-medium text-slate-700">Prompt body (use placeholders: {topic}, {tone}, {length})</label>
                <textarea
                    id="body"
                    name="body"
                    rows="5"
                    required
                    placeholder="e.g. Write a blog post about {topic} in a {tone} tone. Length: {length}."
                    class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-blue focus:ring-brand-blue"
                >{{ old('body') }}</textarea>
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
                        <option value="{{ $key }}" {{ old('tool') === $key ? 'selected' : '' }}>{{ $t['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="rounded-lg bg-brand-blue px-4 py-2 font-medium text-white shadow-sm hover:bg-brand-blue-dark"
                >
                    Create Template
                </button>
                <a href="{{ route('templates.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 font-medium text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-dashboard-layout>
