<?php

namespace App\Services;

use App\Models\Business;

class BusinessService
{
    public function __construct(
        private URLContentService $urlContentService,
        private PDFTextExtractionService $pdfTextExtractor,
        private WebsiteGeneratorService $websiteGeneratorService
    ) {}

    private function insertBusiness(array $data): Business
    {
        return Business::create([
            'business_name' => $data['business_name'],
            'city' => $data['city'] ?? null,
            'website_url' => $data['website_url'] ?? null,
            'instagram_url' => $data['instagram_url'] ?? null,
            'facebook_url' => $data['facebook_url'] ?? null,
            'google_business_url' => $data['google_business_url'] ?? null,
        ]);
    }

    public function store(array $data): Business
    {
        
        $business = $this->insertBusiness($data);

       
        $business->update([
            'website_content' => $this->urlContentService
                ->getTheUrlContent($data['website_url'] ?? null),

            'instagram_content' => $this->urlContentService
                ->getTheUrlContent($data['instagram_url'] ?? null),

            'facebook_content' => $this->urlContentService
                ->getTheUrlContent($data['facebook_url'] ?? null),

            'google_business_content' => $this->urlContentService
                ->getTheUrlContent($data['google_business_url'] ?? null),
        ]);

       
        if (isset($data['business_pdf'])) {
            $file = $data['business_pdf'];

            $path = $file->store('business-documents', 'public');

            $text = $this->pdfTextExtractor->extractText(
                storage_path('app/public/' . $path)
            );

            $business->files()->create([
                'file_type' => 'business_pdf',
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'extracted_text' => $text,
            ]);
        }

        
        if (isset($data['price_list'])) {
            $file = $data['price_list'];

            $path = $file->store('price-lists', 'public');

            $text = $this->pdfTextExtractor->extractText(
                storage_path('app/public/' . $path)
            );

            $business->files()->create([
                'file_type' => 'price_list',
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'extracted_text' => $text,
            ]);
        }

      
        if (isset($data['photos'])) {
            foreach ($data['photos'] as $photo) {
                $path = $photo->store('business-photos', 'public');

                $business->files()->create([
                    'file_type' => 'photo',
                    'file_path' => $path,
                    'original_name' => $photo->getClientOriginalName(),
                    'mime_type' => $photo->getMimeType(),
                    'file_size' => $photo->getSize(),
                ]);
            }
        }

      
        $business->load('files');

       
        $websiteContent = $this->websiteGeneratorService
            ->generate($business);

       
        $business->generatedWeb()->updateOrCreate(
            [],
            [
                'website_content' => $websiteContent,
            ]
        );

       
        return $business->load('files', 'generatedWeb');
    }
}
