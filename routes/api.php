<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProductAIController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// AI Endpoints
Route::prefix('ai')->group(function () {
    Route::post('/generate-description', [ProductAIController::class, 'generateDescription']);
    Route::post('/analyze-sentiment', [ProductAIController::class, 'analyzeSentiment']);

    // Recommendation endpoints
    Route::post('/recommendations', [ProductAIController::class, 'getRecommendations']);
    Route::post('/track-view', [ProductAIController::class, 'trackView']);
    Route::post('/ai-suggestion', [ProductAIController::class, 'getAISuggestion']);
    
    // Image Recognition
    Route::post('/analyze-image', [ProductAIController::class, 'analyzeImage']);

    

});