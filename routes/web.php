<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\SellerController;

// Public Routes
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Add web route for states (for web forms)
Route::get('/states/{countryId}', function ($countryId) {
    $states = \App\Models\State::where('country_id', $countryId)->get();
    return response()->json($states);
})->name('states.by-country');
// Admin Web Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/create-seller', [AdminController::class, 'createSellerForm'])->name('admin.create-seller');
    Route::post('/create-seller', [AdminController::class, 'createSeller']);
    Route::get('/sellers', [AdminController::class, 'listSellers'])->name('admin.sellers');
    Route::get('/countries', [AdminController::class, 'listCountries'])->name('admin.countries');
    Route::get('/skills', [AdminController::class, 'listSkills'])->name('admin.skills');
});

// Seller Web Routes
Route::middleware(['auth', 'role:seller'])->prefix('seller')->group(function () {
    Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('seller.dashboard');
    Route::get('/add-product', [SellerController::class, 'addProductForm'])->name('seller.add-product');
    Route::post('/add-product', [SellerController::class, 'addProduct'])->name('seller.add-product.post');
    Route::get('/products', [SellerController::class, 'listProducts'])->name('seller.products');
    Route::get('/product/{id}/pdf', [SellerController::class, 'generateProductPdf']);
    Route::delete('/product/{id}', [SellerController::class, 'deleteProduct']);
});