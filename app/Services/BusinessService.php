<?php

namespace App\Services;

class BusinessService
{
    public function store(array $data): array
    {

        $filePaths = [];

        // Store business PDF
        if (isset($data['business_pdf'])) {
            $filePaths['business_pdf'] = $data['business_pdf']
                ->store('business-documents', 'public');
        }

        // Store price list
        if (isset($data['price_list'])) {
            $filePaths['price_list'] = $data['price_list']
                ->store('price-lists', 'public');
        }

        // Store business photos
        if (isset($data['photos'])) {
            $photoPaths = [];

            foreach ($data['photos'] as $photo) {
                $photoPaths[] = $photo->store('business-photos', 'public');
            }

            $filePaths['photos'] = $photoPaths;
        }

        return $filePaths;
    }
}
