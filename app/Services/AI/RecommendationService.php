<?php

namespace App\Services\AI;

use App\Models\Product;
use App\Models\UserPreference;
use App\Services\AI\GeminiService;
use Illuminate\Support\Facades\DB;
use Exception;

class RecommendationService extends BaseAIService
{
    private $gemini;
    
    public function __construct()
    {
        $this->gemini = new GeminiService();
    }
    
    /**
     * Kullanıcıya ürün önerileri oluştur
     */
    public function generateRecommendations(int $userId, int $limit = 10): array
    {
        try {
            // Kullanıcı tercihlerini al
            $preferences = $this->getUserPreferences($userId);
            
            // Önerileri oluştur
            $recommendations = [];
            
            // 1. Son baktığı ürünlere göre öner
            $similarProducts = $this->getSimilarProducts($preferences['viewed_products'] ?? [], 3);
            
            // 2. Favori kategorilerden öner
            $categoryProducts = $this->getProductsByCategories($preferences['favorite_categories'] ?? [], 3);
            
            // 3. Popüler ürünleri ekle
            $popularProducts = $this->getPopularProducts(4);
            
            // Birleştir ve karıştır
            $recommendations = array_merge($similarProducts, $categoryProducts, $popularProducts);
            $recommendations = array_unique($recommendations, SORT_REGULAR);
            $recommendations = array_slice($recommendations, 0, $limit);
            
            return [
                'success' => true,
                'recommendations' => $recommendations,
                'count' => count($recommendations)
            ];
            
        } catch (Exception $e) {
            \Log::error('Recommendation Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'Öneriler oluşturulamadı'
            ];
        }
    }
    
    /**
     * Kullanıcı tercihlerini al veya oluştur
     */
    private function getUserPreferences(int $userId): array
    {
        $preference = UserPreference::where('user_id', $userId)->first();
        
        if (!$preference) {
            return [
                'viewed_products' => [],
                'favorite_categories' => [],
                'search_history' => []
            ];
        }
        
        return [
            'viewed_products' => $preference->viewed_products ?? [],
            'favorite_categories' => $preference->favorite_categories ?? [],
            'search_history' => $preference->search_history ?? []
        ];
    }
    
    /**
     * Benzer ürünleri bul
     */
    private function getSimilarProducts(array $viewedProductIds, int $limit): array
    {
        if (empty($viewedProductIds)) {
            return [];
        }
        
        // Son bakılan ürünü al
        $lastViewed = Product::find(end($viewedProductIds));
        
        if (!$lastViewed) {
            return [];
        }
        
        // Aynı kategoriden başka ürünler
        return Product::where('category_id', $lastViewed->category_id)
            ->where('id', '!=', $lastViewed->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit($limit)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'reason' => 'Baktığınız ürüne benzer'
                ];
            })
            ->toArray();
    }
    
    /**
     * Favori kategorilerden ürün getir
     */
    private function getProductsByCategories(array $categoryIds, int $limit): array
    {
        if (empty($categoryIds)) {
            return [];
        }
        
        return Product::whereIn('category_id', $categoryIds)
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit($limit)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'reason' => 'Beğendiğiniz kategorilerden'
                ];
            })
            ->toArray();
    }
    
    /**
     * Popüler ürünleri getir
     */
    private function getPopularProducts(int $limit): array
    {
        return Product::where('is_active', true)
            ->inRandomOrder()
            ->limit($limit)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'reason' => 'Popüler ürünler'
                ];
            })
            ->toArray();
    }
    /**
     * Kullanıcının ürün görüntüleme davranışını kaydet
     */
    public function trackProductView(int $userId, int $productId): void
    {
        try {
            \Log::info("Track Product View Called", [
                'user_id' => $userId,
                'product_id' => $productId
            ]);
            $preference = UserPreference::firstOrCreate(
                ['user_id' => $userId],
                [
                    'viewed_products' => [],
                    'favorite_categories' => [],
                    'search_history' => []
                ]
            );
            \Log::info("Preference Found/Created", [
                'preference_id' => $preference->id,
                'current_viewed' => $preference->viewed_products
            ]);
            
            
            $viewedProducts = $preference->viewed_products ?? [];
            
            // Ürünü ekle (tekrar varsa sona taşı)
            $viewedProducts = array_diff($viewedProducts, [$productId]);
            $viewedProducts[] = $productId;
            
            // Son 20 ürünü tut
            $viewedProducts = array_slice($viewedProducts, -20);
            
            $preference->viewed_products = $viewedProducts;
            
            // Kategoriyi favorilere ekle
            $product = Product::find($productId);
            if ($product) {
                $favoriteCategories = $preference->favorite_categories ?? [];
                
                if (!in_array($product->category_id, $favoriteCategories)) {
                    $favoriteCategories[] = $product->category_id;
                    $preference->favorite_categories = $favoriteCategories;
                }
            }
            
            $preference->save();
            
        } catch (Exception $e) {
            \Log::error('Track Product View Error: ' . $e->getMessage());
        }
    }
    
    /**
     * AI ile akıllı öneri oluştur (gelişmiş)
     */
    public function generateAIRecommendation(int $userId, string $context = ''): array
    {
        try {
            $preferences = $this->getUserPreferences($userId);
            
            // Kullanıcı davranışını AI'ye anlat
            $prompt = $this->buildRecommendationPrompt($preferences, $context);
            $systemInstruction = 'Sen bir e-ticaret öneri uzmanısın. Kullanıcı davranışlarına göre en uygun ürün önerilerini yapıyorsun.';
            
            $result = $this->gemini->generateText($prompt, $systemInstruction);
            
            if ($result['success']) {
                return [
                    'success' => true,
                    'ai_suggestion' => $result['text']
                ];
            }
            
            throw new Exception('AI recommendation failed');
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'AI önerisi oluşturulamadı'
            ];
        }
    }
    

    /**
     * AI için prompt oluştur
     */
    private function buildRecommendationPrompt(array $preferences, string $context): string
    {
        $viewedProducts = $preferences['viewed_products'] ?? [];
        $favoriteCategories = $preferences['favorite_categories'] ?? [];
        
        $prompt = "Bir e-ticaret kullanıcısının davranışları:\n\n";
        
        // Eğer ürün görüntülemesi varsa
        if (!empty($viewedProducts)) {
            $products = Product::whereIn('id', $viewedProducts)->get();
            $productNames = $products->pluck('name')->toArray();
            
            $prompt .= "Son baktığı ürünler:\n";
            foreach ($productNames as $name) {
                $prompt .= "- {$name}\n";
            }
            $prompt .= "\n";
        } else {
            $prompt .= "Henüz hiçbir ürüne bakmadı.\n\n";
        }
        
        // Kategori bilgisi
        if (!empty($favoriteCategories)) {
            $categories = \App\Models\Category::whereIn('id', $favoriteCategories)->get();
            $categoryNames = $categories->pluck('name')->toArray();
            
            $prompt .= "İlgi gösterdiği kategoriler: " . implode(', ', $categoryNames) . "\n\n";
        }
        
        if ($context) {
            $prompt .= "Kullanıcının notu: \"{$context}\"\n\n";
        }
        
        $prompt .= "Bu kullanıcıya 2-3 cümlelik kişiselleştirilmiş ve spesifik bir ürün önerisi yaz. " .
                "Baktığı ürünleri dikkate al ve somut önerilerde bulun.";
        
        return $prompt;
    }
}