<?php

namespace App\Services;

use App\Models\Business;

class BusinessService
{

    public function insertBusiness(array $data): Business{
        return Business::create([
            'business_name' =>$data['business_name'],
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

        // dd($business->id);

        // Store business PDF
        if (isset($data['business_pdf'])) {
            $file = $data['business_pdf'];
            $path = $file->store('business-documents', 'public');
            $business->files()->create([
                'file_type' => 'business_pdf',
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        // Store price list
        if (isset($data['price_list'])) {
            $file = $data['price_list'];
            $path = $file->store('price-lists', 'public');
            $business->files()->create([
            'file_type' => 'price_list',
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);

        }

        // Store business photos
        // if (isset($data['photos'])) {
        //     $photoPaths = [];

        //     foreach ($data['photos'] as $photo) {
        //         $photoPaths[] = $photo->store('business-photos', 'public');
        //     }

        //     $filePaths['photos'] = $photoPaths;
        // }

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
    return $business->load('files');
    }
}
