<?php
namespace App\Services\AI;

use OpenAI\Laravel\Facades\OpenAI;
use App\Services\AI\GeminiService;
use Exception;

class ProductDescriptionService extends BaseAIService
{/**
 * Ürün açıklaması oluştur
 */
public function generate(array $productData): array
{
    // Cache key oluştur
    $cacheKey = 'product_desc_' . md5(json_encode($productData));
    
    return $this->getCached($cacheKey, function() use ($productData) {
        
        try {
            // Gemini servisini kullan
            $gemini = new GeminiService();
            
            $prompt = $this->buildPrompt($productData);
            $systemInstruction = 'Sen profesyonel bir e-ticaret içerik yazarısın. Türkçe, akıcı ve satış odaklı açıklamalar yazıyorsun.';
            
            $result = $gemini->generateText($prompt, $systemInstruction);
            
            if ($result['success']) {
                return [
                    'success' => true,
                    'description' => $result['text'],
                    'source' => 'gemini'
                ];
            }
            
            // Gemini başarısız - Template kullan
            throw new Exception('Gemini unavailable');

        } catch (Exception $e) {
            \Log::warning('Gemini Error - Using Fallback: ' . $e->getMessage());
            
            return [
                'success' => true,
                'description' => $this->generateFallbackDescription($productData),
                'source' => 'template',
                'note' => 'AI kullanılamadı'
            ];
        }
        
    }, 1440);
}
    /**
     * Prompt oluştur
     */
    private function buildPrompt(array $data): string
    {
        $prompt = "Aşağıdaki ürün için çekici bir açıklama yaz:\n\n";
        $prompt .= "Ürün Adı: " . ($data['name'] ?? 'Bilinmiyor') . "\n";
        $prompt .= "Kategori: " . ($data['category'] ?? 'Genel') . "\n";
        $prompt .= "Fiyat: " . ($data['price'] ?? '') . " TL\n\n";
        $prompt .= "Açıklama 100-150 kelime olsun.";
        
        return $prompt;
    }
    
    /**
     * Template ile açıklama oluştur
     */
    private function generateFallbackDescription(array $data): string
    {
        $name = $data['name'] ?? 'Ürün';
        $category = $data['category'] ?? 'Genel';
        $price = $data['price'] ?? '0';
        
        return "**{$name}** modern teknolojinin en yeni ürünlerinden biridir. " .
               "{$category} kategorisinde öne çıkan bu ürün, kullanıcılarına " .
               "mükemmel bir deneyim sunuyor. Yüksek kalitesi ve şık tasarımıyla " .
               "dikkat çeken **{$name}**, {$price} TL fiyatıyla cazip bir seçenek. " .
               "Günlük kullanımda size kolaylık sağlayacak bu ürünü kaçırmayın! " .
               "Detaylı özellikler ve kullanıcı yorumları için ürün sayfasını ziyaret edebilirsiniz.";
    }
}