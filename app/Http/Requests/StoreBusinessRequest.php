<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

use Illuminate\Foundation\Http\FormRequest;

class StoreBusinessRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
     public function rules(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:150', 'unique:businesses,business_name'],

            'city' => 'nullable|string|max:100',
            
            'website_url' => 'nullable|url|max:100',
        
            'instagram_url' => 'nullable|url|max:100',
            
            'facebook_url' => 'nullable|url|max:100',
            
            'google_business_url' => 'nullable|url|max:100',

            // Only one business PDF
            'business_pdf' => 'nullable|file|mimes:pdf|max:5120',

            // Only one price list PDF
            'price_list' => 'nullable|file|mimes:pdf|max:5120',

            //only four photos
            'photos' => 'nullable|array|max:4',

            'photos.*' => 'image|mimes:jpg,jpeg,png|max:5120',

            'website_url' => 'nullable|string|max:100',

            'instagram_url' => 'nullable|string|max:100',

            'facebook_url' => 'nullable|string|max:100',

            'google_business_url' => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'business_name.required' => 'Please enter your business name.',
            'business_name.max' => 'Business name cannot exceed 150 characters.',

            'city.max' => 'City name cannot exceed 100 characters.',

            'business_pdf.mimes' => 'Business document must be a PDF.',
            'business_pdf.max' => 'Business document cannot exceed 5 MB.',

            'price_list.mimes' => 'Price list must be a PDF.',
            'price_list.max' => 'Price list cannot exceed 5 MB.',

            'photos.max' => 'You can upload a maximum of 4 photos.',
            'photos.*.image' => 'Each uploaded file must be an image.',
            'photos.*.mimes' => 'Photos must be JPG or PNG.',
            'photos.*.max' => 'Each photo cannot exceed 5 MB.',
            'google_business_url.max' => 'url is exceeding the max limit',
            'facebook_url.max' => 'url is exceeding the max limit',
            'instagram_url' => 'url is exceeding the max limit',
            'website_url.max' => 'url is exceeding the max limit',

        ];
    }
}
