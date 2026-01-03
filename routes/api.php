<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\SellerController;
use App\Http\Controllers\Api\UtilityController;

// Public Routes
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');
});

// Utility Routes (Public)
Route::prefix('utilities')->group(function () {
    Route::get('/countries', [UtilityController::class, 'getCountries']);
    Route::get('/states/{countryId}', [UtilityController::class, 'getStates']);
    Route::get('/skills', [UtilityController::class, 'getSkills']);
});

// Admin Routes (Protected)
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/stats', [AdminController::class, 'getStats']);
    Route::post('/create-seller', [AdminController::class, 'createSeller']);
    Route::get('/sellers', [AdminController::class, 'listSellers']);
    Route::get('/seller/{id}', [AdminController::class, 'getSeller']);
});

// Seller Routes (Protected)
Route::middleware(['auth:sanctum', 'role:seller'])->prefix('seller')->group(function () {
    Route::post('/add-product', [SellerController::class, 'addProduct']);
    Route::get('/products', [SellerController::class, 'listProducts']);
    Route::get('/product/{id}', [SellerController::class, 'getProduct']);
    Route::get('/product/{id}/pdf', [SellerController::class, 'generateProductPdf']);
    Route::delete('/product/{id}', [SellerController::class, 'deleteProduct']);
});