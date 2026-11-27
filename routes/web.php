<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BusinessController;

Route::get('/', function () {
    return view('business.home');
})
->name('home');

Route::get('/business/form',[BusinessController::class,'create'])
    ->name('business.form');


Route::post('business/form',[BusinessController::class,'store'])
->name('business.store');

// Route::post('/business/form',function (Request request) {
// });
