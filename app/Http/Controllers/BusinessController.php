<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;

class BusinessController extends Controller
{
    public function create(){
        return view('business.form');
    }

    public function store(Request $request){

    // $validated = $request->validate([
    //     'business_name' => 'nullable|string|max:255',
    //     'category' => 'nullable|string|max:100',
    //     'city' => 'nullable|string|max:100',
    //     'description' => 'nullable|string|max:2000',

    //     'phone' => 'nullable|string|max:20',
    //     'contact_email' => 'nullable|email',
    //     'address' => 'nullable|string|max:500',

    //     'website_url' => 'nullable|url',
    //     'instagram_url' => 'nullable|url',
    //     'facebook_url' => 'nullable|url',
    //     'linkedin_url' => 'nullable|url',
    //     'google_business_url' => 'nullable|url',

    //     'instructions' => 'nullable|string|max:2000',

    //     'business_pdf' => 'nullable|file|mimes:pdf|max:10240',
    //     'price_list' => 'nullable|file|mimes:pdf|max:10240',

    //     'other_documents' => 'nullable|array',
    //     'other_documents.*' => 'file|mimes:pdf|max:10240',

    //     'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

    //     'photos' => 'nullable|array|max:10',
    //     'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',

    // ]);

    $validator = Validator::make($request->all(), [

        // Business details
        'business_name' => 'nullable|string|max:255',
        'category' => 'nullable|string|max:100',
        'city' => 'nullable|string|max:100',
        'description' => 'nullable|string|max:2000',

        // Contact details
        'phone' => 'nullable|string|max:20',
        'contact_email' => 'nullable|email|max:255',
        'address' => 'nullable|string|max:500',

        // Online presence
        'website_url' => 'nullable|url|max:2048',
        'instagram_url' => 'nullable|url|max:2048',
        'facebook_url' => 'nullable|url|max:2048',
        'linkedin_url' => 'nullable|url|max:2048',
        'google_business_url' => 'nullable|url|max:2048',

        // Additional instructions
        'instructions' => 'nullable|string|max:2000',

        // Documents
        'business_pdf' => 'nullable|file|mimes:pdf|max:10240',
        'price_list' => 'nullable|file|mimes:pdf|max:10240',

        'other_documents' => 'nullable|array|max:5',
        'other_documents.*' => 'file|mimes:pdf|max:10240',

        // Images
        'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

        'photos' => 'nullable|array|max:10',
        'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',

    ]);

    // Ensuring if the user has provided enough information
    // to identify the business.
    $validator->after(function ($validator) use ($request) {

        $hasBusinessName = filled($request->input('business_name'));

        $hasOnlineLink =
            filled($request->input('website_url')) ||
            filled($request->input('google_business_url')) ||
            filled($request->input('instagram_url')) ||
            filled($request->input('facebook_url')) ||
            filled($request->input('linkedin_url'));

        if (!$hasBusinessName && !$hasOnlineLink) {
            $validator->errors()->add(
                'business_name',
                'Please provide a business name or at least one online business link.'
            );
        }
    });

    $validated = $validator->validate();

    return view('business.review', [
        'business' => $validated
    ]);
    }
}
