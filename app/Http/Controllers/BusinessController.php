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

}
