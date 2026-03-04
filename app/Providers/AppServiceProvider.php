<?php

namespace App\Providers;

use App\Services\AIService;
use Illuminate\Support\ServiceProvider;
use OpenAI\Client as OpenAIClient;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(OpenAIClient::class, function () {
            return \OpenAI::client(config('services.openai.api_key'));
        });

        $this->app->singleton(AIService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
