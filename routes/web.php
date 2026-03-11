<?php

use App\Http\Controllers\Api\V1\Auth\GoogleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/google/redirect', [GoogleController::class, 'redirect']);
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

// Route::get('/me', fn() => auth()->user());
 //Route::post('/add_to_cart' ,[CartController::class , 'addToCart'])->name('addToCart');
