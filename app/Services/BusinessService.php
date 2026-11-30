<?php

namespace App\Services;

use App\Models\Business;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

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

    private function extractPdfTextSafely(string $fullPath, string $fileType): ?string
    {
        try {
            $text = $this->pdfTextExtractor->extractText($fullPath);
            $cleaned = trim((string) $text);

            if ($cleaned === '') {
                Log::warning("PDF text extraction returned empty for {$fileType}", [
                    'path' => $fullPath,
                ]);
                return null;
            }

            $normalized = preg_replace('/[ \t]+/', ' ', $cleaned) ?? $cleaned;
            $normalized = preg_replace("/\n{3,}/", "\n\n", $normalized) ?? $normalized;

            return trim($normalized);
        } catch (\Throwable $e) {
            Log::error("Failed extracting text from {$fileType} PDF", [
                'path' => $fullPath,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function storePdfFile(
        Business $business,
        UploadedFile $file,
        string $fileType,
        string $folder
    ): void {
        $path = $file->store($folder, 'public');
        $fullPath = Storage::disk('public')->path($path);

        if (!file_exists($fullPath)) {
            throw new RuntimeException("Stored PDF not found at: {$fullPath}");
        }

        $extractedText = $this->extractPdfTextSafely($fullPath, $fileType);

        $business->files()->create([
            'file_type' => $fileType,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'extracted_text' => $extractedText,
        ]);
    }

    private function storePhotos(Business $business, ?array $photos): void
    {
        if (empty($photos)) {
            return;
        }

        foreach ($photos as $photo) {
            if (!$photo instanceof UploadedFile) {
                continue;
            }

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

    public function store(array $data): Business
    {
        $business = $this->insertBusiness($data);

        $business->update([
            'website_content' => $this->urlContentService->getTheUrlContent($data['website_url'] ?? null),
            'instagram_content' => $this->urlContentService->getTheUrlContent($data['instagram_url'] ?? null),
            'facebook_content' => $this->urlContentService->getTheUrlContent($data['facebook_url'] ?? null),
            'google_business_content' => $this->urlContentService->getTheUrlContent($data['google_business_url'] ?? null),
        ]);

        if (!empty($data['business_pdf']) && $data['business_pdf'] instanceof UploadedFile) {
            $this->storePdfFile($business, $data['business_pdf'], 'business_pdf', 'business-documents');
        }

        if (!empty($data['price_list']) && $data['price_list'] instanceof UploadedFile) {
            $this->storePdfFile($business, $data['price_list'], 'price_list', 'price-lists');
        }

        $this->storePhotos($business, $data['photos'] ?? null);

        $business->load('files');

        $websiteContent = $this->websiteGeneratorService->generate($business);

        $business->generatedWeb()->updateOrCreate(
            [],
            [
                'website_content' => $websiteContent,
            ]
        );

        return $business->load('files', 'generatedWeb');
    }
}