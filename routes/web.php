<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;

// Ana sayfa direkt admin'e yönlendir
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// Admin Panel Routes
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Products
    Route::resource('products', AdminProductController::class);
    
    // Categories
    Route::resource('categories', AdminCategoryController::class);
    
    // AI Tools
    Route::prefix('ai-tools')->name('ai-tools.')->group(function () {
        Route::get('/description', function () {
            return view('admin.ai-tools.description');
        })->name('description');
        
        Route::get('/sentiment', function () {
            return view('admin.ai-tools.sentiment');
        })->name('sentiment');
        
        Route::get('/recommendation', function () {
            return view('admin.ai-tools.recommendation');
        })->name('recommendation');
        
        Route::get('/image-recognition', function () {
            return view('admin.ai-tools.image-recognition');
        })->name('image-recognition');
    });
});