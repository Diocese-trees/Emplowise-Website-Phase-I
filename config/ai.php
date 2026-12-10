<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Groq Free-Tier Inference (Primary OpenAI-compatible provider)
    |--------------------------------------------------------------------------
    |
    | Free API keys from console.groq.com run Llama 3.3 70B with an instant
    | 8B fallback, grounded on Emplowise FAQ, documentation, and staff insight.
    |
    */

    'groq' => [
        'api_key' => env('GROQ_API_KEY'),
        'base_url' => env('GROQ_BASE_URL', 'https://api.groq.com/openai/v1'),
        'primary_model' => env('GROQ_PRIMARY_MODEL', 'llama-3.3-70b-versatile'),
        'fallback_model' => env('GROQ_FALLBACK_MODEL', 'llama-3.1-8b-instant'),
        'timeout' => (int) env('GROQ_TIMEOUT', 25),
        'connect_timeout' => (int) env('GROQ_CONNECT_TIMEOUT', 8),
    ],

    /*
    |--------------------------------------------------------------------------
    | Alibaba Cloud Model Studio (Secondary OpenAI-compatible provider)
    |--------------------------------------------------------------------------
    */

    'alibaba' => [
        'api_key' => env('ALIBABA_CLOUD_API_KEY'),
        'base_url' => env('ALIBABA_CLOUD_BASE_URL', 'https://dashscope-intl.aliyuncs.com/compatible-mode/v1'),
        'primary_model' => env('ALIBABA_CLOUD_PRIMARY_MODEL', 'qwen-max'),
        'fallback_model' => env('ALIBABA_CLOUD_FALLBACK_MODEL', 'kimi'),
        'timeout' => (int) env('ALIBABA_CLOUD_TIMEOUT', 45),
        'connect_timeout' => (int) env('ALIBABA_CLOUD_CONNECT_TIMEOUT', 10),
    ],

];
