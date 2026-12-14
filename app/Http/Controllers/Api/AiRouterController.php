<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiRouterController extends Controller
{
    public function route(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'provider' => ['nullable', 'string', 'in:auto,deterministic,ollama_local,groq_free,openrouter_free,gemini_free'],
            'redact_pii' => ['nullable', 'boolean'],
        ]);

        $redact = $validated['redact_pii'] ?? true;
        $message = $validated['message'];
        if ($redact) {
            $message = (string) preg_replace('/\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}\b/i', '[REDACTED_EMAIL]', $message);
            $message = (string) preg_replace('/\b\d{5}-\d{7}-\d\b/', '[REDACTED_ID]', $message);
            $message = (string) preg_replace('/(?:\+?\d[\d\s().-]{7,}\d)/', '[REDACTED_PHONE]', $message);
        }

        return response()->json([
            'ok' => true,
            'route_order' => ['deterministic', 'ollama_local', 'groq_free', 'openrouter_free', 'gemini_free'],
            'selected_provider' => $validated['provider'] ?? 'auto',
            'pii_redacted' => (bool) $redact,
            'sanitized_preview' => mb_substr($message, 0, 240),
            'security_policy' => 'Zero server key logging; client keys stay in browser sessionStorage.',
        ]);
    }
}
