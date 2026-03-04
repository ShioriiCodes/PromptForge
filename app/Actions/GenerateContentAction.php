<?php

namespace App\Actions;

use App\Models\Generation;
use App\Models\User;
use App\Services\AIService;
use Illuminate\Support\Str;

class GenerateContentAction
{
    public function __construct(
        protected AIService $aiService
    ) {}

    /**
     * Generate AI content and persist the generation.
     */
    public function execute(User $user, string $tool, string $prompt, ?string $templateBody = null): Generation
    {
        $systemPrompt = $templateBody
            ? $this->buildSystemFromTemplate($templateBody)
            : $this->defaultSystemPrompt($tool);

        $result = $this->aiService->generate($prompt, $systemPrompt);

        return Generation::create([
            'user_id' => $user->id,
            'tool' => $tool,
            'prompt' => $prompt,
            'result' => $result,
        ]);
    }

    protected function defaultSystemPrompt(string $tool): string
    {
        return match (Str::lower($tool)) {
            'blog' => 'You are an expert content writer. Write engaging, SEO-friendly blog posts.',
            'instagram' => 'You are a social media expert. Write catchy Instagram captions with relevant hashtags.',
            'product' => 'You are an e-commerce copywriter. Write compelling product descriptions that drive sales.',
            'email' => 'You are a professional email writer. Write clear, persuasive emails.',
            default => 'You are a helpful assistant. Generate high-quality content based on the user request.',
        };
    }

    protected function buildSystemFromTemplate(string $templateBody): string
    {
        return 'Follow this instruction: ' . $templateBody;
    }
}
