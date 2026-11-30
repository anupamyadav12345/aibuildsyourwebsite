<?php

namespace App\Services;

use App\Models\Business;
use RuntimeException;

class WebsiteGeneratorService
{
    public function __construct(
        private GroqService $groqService
    ) {}

    public function generate(Business $business): array
    {
        // Collect uploaded file information
        $files = $business->files->map(function ($file) {
            return [
                'type' => $file->file_type,
                'name' => $file->original_name,
                'extracted_text' => $file->extracted_text,
            ];
        })->toArray();

        // Collect all available business information
        $businessData = [
            'business_name' => $business->business_name,
            'city' => $business->city,
            'website_content' => $business->website_content,
            'instagram_content' => $business->instagram_content,
            'facebook_content' => $business->facebook_content,
            'google_business_content' => $business->google_business_content,
            'uploaded_files' => $files,
        ];

        $prompt = "
You are a professional website content generator.

Generate website content using ONLY the business information provided below.

IMPORTANT RULES:
1. Never invent business facts.
2. Do not invent prices, addresses, phone numbers or services.
3. If information is unavailable, return null or an empty array.
4. Use clear, professional and attractive website content.
5. Return ONLY valid JSON. Do not include Markdown or explanations.

Use this JSON structure:

{
    \"hero\": {
        \"heading\": \"\",
        \"subheading\": \"\"
    },
    \"about\": {
        \"title\": \"\",
        \"description\": \"\"
    },
    \"services\": [],
    \"contact\": {
        \"city\": null,
        \"phone\": null,
        \"email\": null,
        \"address\": null
    },
    \"needs_owner_confirmation\": []
}

Business information:

" . json_encode($businessData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        $response = $this->groqService->generateContent($prompt);

        $websiteContent = json_decode($response, true);

        if (!is_array($websiteContent)) {
            throw new RuntimeException(
                'AI returned invalid JSON website content.'
            );
        }

        return $websiteContent;
    }
}
