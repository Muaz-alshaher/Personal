<?php

use App\Http\Controllers\Api\V1\ArticalController;
use App\Http\Controllers\Api\V1\Auth\GoogleController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\CertificateController;
use App\Http\Controllers\Api\V1\ConectController;
use App\Http\Controllers\Api\V1\CvController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\ExperiansController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\V1\Auth\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');



Route::prefix('v1')->name('api.v1.')->group(function () {
    // Example user resource routes
   // Route::get('/users', [AuthController::class, 'index'])->name('users.index');
 Route::get('/auth/google/redirect', [GoogleController::class, 'redirect']);
 Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

 Route::post('/login',[LoginController::class,'Login'])->name('login');
 Route::post('/logout',[LoginController::class, 'Logout'])->name('logout') ;
 Route::get('/show_users',[GoogleController::class, 'get_user']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
 });


 Route::post('/store_product' ,[ProductController::class , 'store_product'])->name('store_product');
 Route::get('/show_product' ,[ProductController::class , 'show_product'])->name('show_product');
 Route::get('/show_product/{id}',[ProductController::class,'product'])->name('product');
 Route::post('/update_product/{id}' ,[ProductController::class , 'update_product'])->name('update_product');
 Route::delete('/delete_product/{id}' ,[ProductController::class , 'delete_product'])->name('delete_product');
 Route::get('/search_product' ,[ProductController::class , 'search_product'])->name('search_product');
 Route::middleware('auth:sanctum')->group(function () {
Route::post('/add_to_cart' ,[CartController::class , 'addToCart'])->name('addToCart');
Route::patch('/update_cart/{id}',[CartController::class, 'updateCart']);
Route::get('/show_cart_user' ,[CartController::class , 'viewCart'])->name('viewCart');
Route::delete('/remove_from_cart/{id}' ,[CartController::class , 'removeFromCart'])->name('removeFromCart');

    Route::post('/add_order' ,[CartController::class , 'addOrder'])->name('addOrder');
    Route::get('/show_orders' ,[CartController::class , 'showOrders'])->name('showOrders');
 });
 Route::get('/show_all_orders' ,[CartController::class , 'showAllOrders'])->name('showAllOrders');



// });
//Cv
Route::post('/store/cv',[CvController::class, 'storeCv'])->name('store.cv');
Route::patch('/update/cv/{id}',[CvController::class, 'updateCv'])->name('cv.update');
Route::delete('/delete/cv/{id}',[CvController::class, 'deleteCv'])->name('cv.delete');
//Experians
Route::post('/store/experians',[ExperiansController::class, 'storeExperians'])->name('experians.store');
Route::patch('/update/experians/{id}',[ExperiansController::class, 'updateExperians'])->name('experians.update');
Route::delete('/delete/experians/{id}',[ExperiansController::class, 'deleteExperians'])->name('experians.delete');
//artical
Route::post('/store/artical',[ArticalController::class, 'storeArtical'])->name('artical.store');
Route::post('/update/artical/{id}',[ArticalController::class, 'updateArtical'])->name('artical.update');
Route::delete('/delete/artical/{id}',[ArticalController::class, 'deleteArtical'])->name('artical.delete');
Route::get('/articles',[ArticalController::class, 'show_article'])->name('article.get');
Route::get('/latest-articles',[ArticalController::class, 'latest_articles']);
//Certificate
Route::post('/store/certificate',[CertificateController::class, 'storeCertificate'])->name('certificate.store');
Route::patch('/update/certificate/{id}',[CertificateController::class, 'updateCertificate'])->name('certificate.update');
//Route::delete('/delete/certificate',[CertificateController::class, 'deleteCertificate'])->name('certificate.delete');
//Conect
Route::post('/store/conect',[ConectController::class, 'storeConect'])->name('conect.store');
Route::get('/show_conect',[ConectController::class, 'get_conect'])->name('conect.get');
//profile
Route::post('/store/profile',[ProfileController::class, 'store_profile'])->name('profile.store');
Route::post('/update/profile',[ProfileController::class, 'update_profile'])->name('profile.update');
Route::get('/show_profile',[ProfileController::class, 'show_profile'])->name('profile.show');
//course

 Route::post('/store_course' ,[CourseController::class , 'store_course'])->name('store_course');
 Route::get('/show_course' ,[CourseController::class , 'show_course'])->name('show_course');
 Route::put('/update_course/{id}' ,[CourseController::class , 'update_course'])->name('update_course');
 Route::delete('/delete_course/{id}' ,[CourseController::class , 'delete_course'])->name('delete_course');

 //admin
 Route::get('/product/count',[AdminController::class, 'number_of_products'])->name('product.name');
Route::get('/product/revenue', [AdminController::class, 'totalRevenue'])->name('product.revenue');
});

