<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBusinessRequest;
use App\Services\BusinessService;
use App\Models\Business;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function create()
    {
        return view('business.form');
    }

    public function store(
        StoreBusinessRequest $request,
        BusinessService $businessService
    ) {
        
        $validatedData = $request->validated();

        $businessModel = $businessService->store($validatedData);
        
        return redirect()->route('website.show', [
            'businessName' => $businessModel->business_name
        ]);
    }

    public function showWebsite($businessName)
    {
        
        $business = Business::with('files', 'generatedWeb')
            ->where('business_name', $businessName)
            ->firstOrFail();

        
        return view('websites.template', [
            'website' => $business->generatedWeb,
            'business' => $business,
        ]);
    }


public function findWebsite(Request $request){
     $request->validate([
        'business_name' => [
            'required',
            'string',
            'max:150',
            'exists:businesses,business_name'
        ]
    ], [
        'business_name.exists' => 'No business found with this name.'
    ]);

    $business = Business::with('generatedWeb')
        ->where('business_name', $request->business_name)
        ->first();

    if (!$business->generatedWeb) {
        return back()
            ->withInput()
            ->withErrors([
                'business_name' => 'This business exists, but its website has not been generated yet.'
            ]);
    }

    return redirect()->route('website.show', [
        'businessName' => $business->business_name
    ]);
}

public function editWebsite($businessName)
{
    $business = Business::with('generatedWeb')
        ->where('business_name', $businessName)
        ->firstOrFail();

    if (!$business->generatedWeb) {
        abort(404, 'Generated website not found.');
    }

    return view('websites.edit', [
        'business' => $business,
        'website' => $business->generatedWeb,
    ]);
}


public function updateWebsite(Request $request, $businessName)
{
    $request->validate([
        'website_content' => ['required', 'string'],
    ]);

    $websiteContent = json_decode(
        $request->website_content,
        true
    );

    if (
        json_last_error() !== JSON_ERROR_NONE ||
        !is_array($websiteContent)
    ) {
        return back()
            ->withInput()
            ->withErrors([
                'website_content' => 'Please enter valid JSON.'
            ]);
    }

    $business = Business::with('generatedWeb')
        ->where('business_name', $businessName)
        ->firstOrFail();

    if (!$business->generatedWeb) {
        abort(404, 'Generated website not found.');
    }

    $business->generatedWeb->update([
        'website_content' => $websiteContent,
    ]);

    return redirect()
        ->route('website.show', [
            'businessName' => $business->business_name
        ])
        ->with('success', 'Website updated successfully!');
}

}
