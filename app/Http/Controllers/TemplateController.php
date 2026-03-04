<?php

namespace App\Http\Controllers;

use App\Models\Template;
use App\Repositories\TemplateRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function __construct(
        protected TemplateRepository $templateRepository
    ) {}

    public function index(): View
    {
        $templates = $this->templateRepository->getAll();

        return view('templates.index', [
            'templates' => $templates,
        ]);
    }

    public function create(): View
    {
        return view('templates.create', [
            'tools' => AIToolController::TOOLS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
            'tool' => ['nullable', 'string', 'in:blog,instagram,product,email'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = true;

        Template::create($validated);

        return redirect()->route('templates.index')
            ->with('success', 'Template created successfully.');
    }

    public function edit(Template $template): View
    {
        return view('templates.edit', [
            'template' => $template,
            'tools' => AIToolController::TOOLS,
        ]);
    }

    public function update(Request $request, Template $template): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
            'tool' => ['nullable', 'string', 'in:blog,instagram,product,email'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        $template->update($validated);

        return redirect()->route('templates.index')
            ->with('success', 'Template updated successfully.');
    }

    public function destroy(Template $template): RedirectResponse
    {
        $template->delete();

        return redirect()->route('templates.index')
            ->with('success', 'Template deleted.');
    }
}
