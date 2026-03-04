<?php

namespace App\Http\Controllers;

use App\Actions\GenerateContentAction;
use App\Models\Credit;
use App\Models\Template;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class GenerateController extends Controller
{
    /** Credits consumed per generation. */
    public const CREDITS_PER_GENERATION = 1;

    public function __construct(
        protected GenerateContentAction $generateContent
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tool' => ['required', 'string', 'in:blog,instagram,product,email'],
            'topic' => ['required', 'string', 'max:1000'],
            'tone' => ['required', 'string', 'max:100'],
            'length' => ['required', 'string', 'in:short,medium,long'],
            'template_id' => ['nullable', 'integer', 'exists:templates,id'],
        ]);

        $user = $request->user();
        $credit = $user->credit ?? $user->credit()->create([
            'total_credits' => Credit::DEFAULT_INITIAL_CREDITS,
            'used_credits' => 0,
        ]);

        if (! $credit->hasRemaining(self::CREDITS_PER_GENERATION)) {
            throw ValidationException::withMessages([
                'generate' => ['You have no credits remaining.'],
            ]);
        }

        $prompt = $this->buildPrompt(
            $validated['topic'],
            $validated['tone'],
            $validated['length'],
            $validated['tool']
        );

        $templateBody = null;
        if (! empty($validated['template_id'])) {
            $template = Template::find($validated['template_id']);
            if ($template) {
                $templateBody = $template->fillPlaceholders([
                    'topic' => $validated['topic'],
                    'tone' => $validated['tone'],
                    'length' => $validated['length'],
                ]);
            }
        }

        try {
            $generation = $this->generateContent->execute(
                $user,
                $validated['tool'],
                $prompt,
                $templateBody
            );
        } catch (\Throwable $e) {
            report($e);
            throw ValidationException::withMessages([
                'generate' => ['AI generation failed. Please check your OpenAI API key and try again.'],
            ]);
        }

        $credit->deduct(self::CREDITS_PER_GENERATION);

        return response()->json([
            'result' => $generation->result,
            'generation_id' => $generation->id,
        ]);
    }

    protected function buildPrompt(string $topic, string $tone, string $length, string $tool): string
    {
        $lengthHint = match ($length) {
            'short' => 'Keep it concise (1-2 short paragraphs or a few sentences).',
            'long' => 'Write in detail (long-form content).',
            default => 'Use medium length.',
        };

        return sprintf(
            "Topic: %s\nTone: %s\nLength: %s\n\n%s",
            $topic,
            $tone,
            $length,
            $lengthHint
        );
    }
}
