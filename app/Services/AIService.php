<?php

namespace App\Services;

use OpenAI\Client;

class AIService
{
    public function __construct(
        protected Client $client
    ) {}

    /**
     * Generate content using OpenAI API.
     */
    public function generate(string $prompt, string $systemPrompt = ''): string
    {
        $messages = [];

        if ($systemPrompt !== '') {
            $messages[] = [
                'role' => 'system',
                'content' => $systemPrompt,
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => $prompt,
        ];

        $response = $this->client->chat()->create([
            'model' => config('services.openai.model', 'gpt-4o-mini'),
            'messages' => $messages,
            'max_tokens' => (int) config('services.openai.max_tokens', 2048),
        ]);

        $content = $response->choices[0]->message->content ?? '';

        return trim($content);
    }
}
