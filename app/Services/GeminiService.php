<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        
    }

    public function generatedContent(string $prompt):string{
        $model = config('services.Grok.grok_key');
        $response = Http::timeout(60)
    ->withHeaders([
        'x-goog-api-key' => config('services.gemini.key'),
    ])
    ->post(
        "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
        [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
        ]
    );

     $response->throw();

    $text = data_get(
        $response->json(),
        'candidates.0.content.parts.0.text'
    );

    if (!$text) {
        throw new RuntimeException(
            'Gemini returned an empty response: ' .
            json_encode($response->json())
        );
    }

    return $text;
    }


}
