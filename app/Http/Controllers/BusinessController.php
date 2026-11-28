<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBusinessRequest;

use Illuminate\Support\Facades\Validator;

use App\Services\BusinessService;

class BusinessController extends Controller
{
    public function create(){
        return view('business.form');
    }

    public function store(
        StoreBusinessRequest $request,
        BusinessService $businessService
     ) {
        //Get validated form data
        $validatedData = $request->validated();

        // Pass the data to the service
        $filePaths = $businessService->store($validatedData);

        return view('business.review',[
            'business' => $validatedData,
        ]);

        //This was just to test if my php is making a tempraray file

    //      dd([
    //     'has_file' => $request->hasFile('price_list'),
    //     'file' => $request->file('price_list'),
    //     'file_error' => $request->file('price_list')?->getError(),
    // ]);

    }
}
