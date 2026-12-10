<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Thin client for Groq's free-tier OpenAI-compatible chat completions API.
 * Credentials come from GROQ_API_KEY in .env (or Vercel/server env vars).
 */
final class GroqClient
{
    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     * @return array{content: string, model: string}
     */
    public function chat(array $messages, float $temperature = 0.5, int $maxTokens = 320): array
    {
        $key = (string) config('ai.groq.api_key');

        if ($key === '') {
            throw new RuntimeException('GROQ_API_KEY is not configured.');
        }

        $models = array_values(array_unique(array_filter([
            (string) config('ai.groq.primary_model'),
            (string) config('ai.groq.fallback_model'),
        ])));

        $lastError = 'No Groq model configured.';

        foreach ($models as $model) {
            try {
                return $this->request($key, $model, $messages, $temperature, $maxTokens);
            } catch (RuntimeException|ConnectionException $exception) {
                $lastError = $exception->getMessage();
            }
        }

        throw new RuntimeException('Groq models unavailable: '.$lastError);
    }

    public function configured(): bool
    {
        return (string) config('ai.groq.api_key') !== '';
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     * @return array{content: string, model: string}
     */
    private function request(
        string $key,
        string $model,
        array $messages,
        float $temperature,
        int $maxTokens,
    ): array {
        $url = rtrim((string) config('ai.groq.base_url'), '/').'/chat/completions';

        $response = Http::withToken($key)
            ->acceptJson()
            ->asJson()
            ->timeout((int) config('ai.groq.timeout', 25))
            ->connectTimeout((int) config('ai.groq.connect_timeout', 8))
            ->post($url, [
                'model' => $model,
                'messages' => $messages,
                'temperature' => $temperature,
                'max_tokens' => $maxTokens,
            ]);

        if ($response->failed()) {
            throw new RuntimeException(sprintf('Groq model %s returned HTTP %s: %s', $model, $response->status(), mb_substr($response->body(), 0, 300)));
        }

        $content = trim((string) $response->json('choices.0.message.content', ''));

        if ($content === '') {
            throw new RuntimeException('Groq model '.$model.' returned an empty completion.');
        }

        return [
            'content' => $content,
            'model' => $model,
        ];
    }
}
