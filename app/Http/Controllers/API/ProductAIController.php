<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\AI\ProductDescriptionService;
use App\Services\AI\SentimentAnalysisService;
use App\Services\AI\RecommendationService;
use App\Services\AI\ImageRecognitionService;
use Illuminate\Http\Request;


class ProductAIController extends Controller
{
    private $descriptionService;
    private $sentimentService;
    private $recommendationService;
    private $imageRecognitionService;
    
    public function __construct(
        ProductDescriptionService $descriptionService,
        SentimentAnalysisService $sentimentService,
        RecommendationService $recommendationService,
        ImageRecognitionService $imageRecognitionService
    ) {
        $this->descriptionService = $descriptionService;
        $this->sentimentService = $sentimentService;
        $this->recommendationService = $recommendationService;
        $this->imageRecognitionService = $imageRecognitionService;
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
    /**
     * Kullanıcıya ürün önerileri getir
     */
    public function getRecommendations(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'limit' => 'nullable|integer|min:1|max:20'
        ]);

        $result = $this->recommendationService->generateRecommendations(
            $validated['user_id'],
            $validated['limit'] ?? 10
        );

        return response()->json($result);
    }

    /**
     * Ürün görüntüleme kaydı
     */
    public function trackView(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'product_id' => 'required|integer'
        ]);

        $this->recommendationService->trackProductView(
            $validated['user_id'],
            $validated['product_id']
        );

        return response()->json([
            'success' => true,
            'message' => 'Görüntüleme kaydedildi'
        ]);
    }

    /**
     * AI ile akıllı öneri
     */
    public function getAISuggestion(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'context' => 'nullable|string|max:500'
        ]);

        $result = $this->recommendationService->generateAIRecommendation(
            $validated['user_id'],
            $validated['context'] ?? ''
        );

        return response()->json($result);
    }
    /**
     * Görsel analizi yap
     */
    public function analyzeImage(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120' // 5MB max
        ]);

        try {
            // Görseli geçici olarak kaydet
            $image = $request->file('image');
            $tempPath = $image->store('temp', 'public');
            $fullPath = storage_path('app/public/' . $tempPath);

            // Analiz et
            $result = $this->imageRecognitionService->analyzeImage($fullPath);

            // Geçici dosyayı sil
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }

            return response()->json($result);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Görsel işlenemedi: ' . $e->getMessage()
            ], 500);
        }
    }

}