<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBusinessRequest;

use App\Services\BusinessService;
use App\Models\Business;

class BusinessController extends Controller
{
    public function create(){
        return view('business.form');
    }

    public function store(
        StoreBusinessRequest $request,
        BusinessService $businessService,
     ) {
        //Get validated form data
        $validatedData = $request->validated();
        $businessModel = $businessService->store($validatedData);


        //this is to retriev
        // dd($data);
        //to avoid the n+1 problem this is the stanard we followed in eloquent
        //use this to retrieve all the files at first also known as eager loading then we can easily 
        //retrive the files and we can filter them as well
        //this you should use when we want to retrieve the existing business that is in the DB
        //In our case we already have the data of the business information and their related files so
        // we don't need to do this
        //$businessesId = Business::with('files')->find(17);

        //
        //to display all the files that this business have
        dd($businessModel->files);

        //to display first files original name
        // dd($businessesId->files[0]->original_name);


        //this is to check what are the loaded files will i just inserted to the DB
        // dd($businessService->store($validatedData));

        return view('business.review',[
            'business' => $validatedData,
        ]);

        //This was just to test if my php is making a tempraray

    //      dd([
    //     'has_file' => $request->hasFile('price_list'),
    //     'file' => $request->file('price_list'),
    //     'file_error' => $request->file('price_list')?->getError(),
    // ]);

    }
}
