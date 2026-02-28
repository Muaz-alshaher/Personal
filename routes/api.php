<?php

use App\Http\Controllers\Api\V1\Auth\GoogleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');




Route::prefix('v1')->name('api.v1.')->group(function () {
    // Example user resource routes
   // Route::get('/users', [AuthController::class, 'index'])->name('users.index');
// Route::get('/auth/google/redirect', [GoogleController::class, 'redirect']);
// Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
 });


});
