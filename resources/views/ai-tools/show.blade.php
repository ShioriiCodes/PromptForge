<x-dashboard-layout>
    <x-slot name="header">{{ $tool['name'] }}</x-slot>

    <div class="mx-auto max-w-4xl space-y-6">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <form id="generate-form" class="space-y-6">
                @csrf
                <input type="hidden" name="tool" value="{{ $toolKey }}">

                <div>
                    <label for="topic" class="block text-sm font-medium text-slate-700">Topic</label>
                    <input
                        type="text"
                        id="topic"
                        name="topic"
                        required
                        placeholder="e.g. Best gaming laptops 2024"
                        class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-blue focus:ring-brand-blue"
                    />
                    @error('topic')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tone" class="block text-sm font-medium text-slate-700">Tone</label>
                    <select
                        id="tone"
                        name="tone"
                        class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-blue focus:ring-brand-blue"
                    >
                        <option value="Professional">Professional</option>
                        <option value="Friendly">Friendly</option>
                        <option value="Casual">Casual</option>
                        <option value="Formal">Formal</option>
                        <option value="Creative">Creative</option>
                    </select>
                </div>

                <div>
                    <label for="length" class="block text-sm font-medium text-slate-700">Length</label>
                    <select
                        id="length"
                        name="length"
                        class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-blue focus:ring-brand-blue"
                    >
                        <option value="short">Short</option>
                        <option value="medium" selected>Medium</option>
                        <option value="long">Long</option>
                    </select>
                </div>

                @if($templates->isNotEmpty())
                <div>
                    <label for="template_id" class="block text-sm font-medium text-slate-700">Template (optional)</label>
                    <select
                        id="template_id"
                        name="template_id"
                        class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-blue focus:ring-brand-blue"
                    >
                        <option value="">None</option>
                        @foreach($templates as $t)
                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-slate-500">Each generation uses 1 credit. <a href="{{ route('billing.index') }}" class="font-medium text-brand-blue hover:text-brand-blue-dark">View credits</a></p>
                    <button
                        type="submit"
                        id="generate-btn"
                        class="inline-flex items-center rounded-xl bg-brand-blue px-4 py-2.5 font-medium text-white shadow-sm hover:bg-brand-blue-dark focus:outline-none focus:ring-2 focus:ring-brand-blue focus:ring-offset-2 disabled:opacity-50"
                    >
                        <span id="btn-text">Generate</span>
                        <span id="btn-spinner" class="ml-2 hidden h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent"></span>
                    </button>
                </div>
            </form>
        </div>

        <div id="result-container" class="hidden rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900">Result</h3>
            <div id="result-content" class="mt-4 whitespace-pre-wrap rounded-lg bg-slate-50 p-4 text-slate-800"></div>
            <p class="mt-2 text-xs text-slate-400">Saved to your history.</p>
        </div>

        <div id="error-container" class="hidden rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
            <p id="error-message"></p>
        </div>
    </div>

    <script>
        document.getElementById('generate-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.target;
            const btn = document.getElementById('generate-btn');
            const btnText = document.getElementById('btn-text');
            const btnSpinner = document.getElementById('btn-spinner');
            const resultContainer = document.getElementById('result-container');
            const resultContent = document.getElementById('result-content');
            const errorContainer = document.getElementById('error-container');
            const errorMessage = document.getElementById('error-message');

            resultContainer.classList.add('hidden');
            errorContainer.classList.add('hidden');
            btn.disabled = true;
            btnText.textContent = 'Generating...';
            btnSpinner.classList.remove('hidden');

            const formData = new FormData(form);
            const payload = Object.fromEntries(formData.entries());
            if (!payload.template_id) payload.template_id = null;
            else payload.template_id = parseInt(payload.template_id, 10);

            try {
                const res = await fetch('{{ route("generate") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    throw new Error(data.message || data.errors?.generate?.[0] || 'Generation failed');
                }

                resultContent.textContent = data.result || '';
                resultContainer.classList.remove('hidden');
            } catch (err) {
                errorMessage.textContent = err.message || 'Something went wrong.';
                errorContainer.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btnText.textContent = 'Generate';
                btnSpinner.classList.add('hidden');
            }
        });
    </script>
</x-dashboard-layout>
