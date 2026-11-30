<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\BusinessController;
use App\Models\Business;

Route::get('/', function () {
    return view('business.home');
})->name('home');

Route::get('/business/form', [BusinessController::class, 'create'])
    ->name('business.form');

Route::post('/business/form', [BusinessController::class, 'store'])
    ->name('business.store');

Route::post('/find-website', [BusinessController::class, 'findWebsite'])
    ->name('website.find');

Route::get('/sites/{businessName}', [BusinessController::class, 'showWebsite'])
    ->name('website.show');

Route::get('/sites/{businessName}/edit', [BusinessController::class, 'editWebsite'])
    ->name('website.edit');

Route::put('/sites/{businessName}', [BusinessController::class, 'updateWebsite'])
    ->name('website.update');