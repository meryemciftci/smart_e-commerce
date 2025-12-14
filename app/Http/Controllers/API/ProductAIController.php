<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\AI\ProductDescriptionService;
use App\Services\AI\SentimentAnalysisService;
use Illuminate\Http\Request;


class ProductAIController extends Controller
{
    private $descriptionService;
    private $sentimentService;
    
    public function __construct(
        ProductDescriptionService $descriptionService,
        SentimentAnalysisService $sentimentService
    ) {
        $this->descriptionService = $descriptionService;
        $this->sentimentService = $sentimentService;
    }

    /**
     * Ürün açıklaması oluştur
     */
    public function generateDescription(Request $request)
    {
        // Gelen verileri doğrula
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'price' => 'nullable|numeric|min:0'
        ]);

        // Açıklama oluştur
        $result = $this->descriptionService->generate($validated);

        // JSON olarak döndür
        return response()->json($result);
    }
    /**
     * Yorum sentiment analizi yap
     */
    public function analyzeSentiment(Request $request)
    {
        // Gelen veriyi doğrula
        $validated = $request->validate([
            'review_text' => 'required|string|min:10|max:1000'
        ]);

        // Analiz yap
        $result = $this->sentimentService->analyze($validated['review_text']);

        // JSON olarak döndür
        return response()->json($result);
    }
}