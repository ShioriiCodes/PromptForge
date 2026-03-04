<?php

namespace App\Http\Controllers;

use App\Repositories\TemplateRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AIToolController extends Controller
{
    public const TOOLS = [
        'blog' => [
            'name' => 'Blog Generator',
            'slug' => 'blog',
            'description' => 'Generate SEO-friendly blog posts.',
            'icon' => 'document-text',
        ],
        'instagram' => [
            'name' => 'Instagram Caption Generator',
            'slug' => 'instagram',
            'description' => 'Create catchy captions and hashtags.',
            'icon' => 'camera',
        ],
        'product' => [
            'name' => 'Product Description Generator',
            'slug' => 'product',
            'description' => 'Write compelling product descriptions.',
            'icon' => 'shopping-bag',
        ],
        'email' => [
            'name' => 'Email Writer',
            'slug' => 'email',
            'description' => 'Draft professional emails.',
            'icon' => 'mail',
        ],
    ];

    public function __construct(
        protected TemplateRepository $templateRepository
    ) {}

    public function index(): View
    {
        return view('ai-tools.index', [
            'tools' => self::TOOLS,
        ]);
    }

    public function show(Request $request, string $tool): View
    {
        if (! array_key_exists($tool, self::TOOLS)) {
            abort(404);
        }

        $templates = $this->templateRepository->getAllActive()
            ->filter(fn ($t) => $t->tool === null || $t->tool === $tool);

        return view('ai-tools.show', [
            'tool' => self::TOOLS[$tool],
            'toolKey' => $tool,
            'templates' => $templates,
        ]);
    }
}
