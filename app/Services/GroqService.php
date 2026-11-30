<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GroqService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function generateContent(string $prompt){
        $response = Http::timeout(60)
            ->withToken(config('services.groq.key'))
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => config('services.groq.model'),

                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],

                'temperature' => 0.4,
                'max_completion_tokens' => 2048,
            ]);

        $response->throw();

        $text = data_get(
            $response->json(),
            'choices.0.message.content'
        );

        if (!is_string($text) || trim($text) === '') {
            throw new RuntimeException('Groq returned an empty response.');
        }

        return $text;
    }
}
