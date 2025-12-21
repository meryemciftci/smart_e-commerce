<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class ImageRecognitionService extends BaseAIService
{
    private $apiKey;
    private $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';
    
    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
    }
    
    /**
     * Görseli analiz et ve kategori bul
     */
    public function analyzeImage(string $imagePath): array
    {
        try {
            // Görseli base64'e çevir
            $imageData = $this->encodeImage($imagePath);
            
            if (!$imageData) {
                throw new Exception('Görsel okunamadı');
            }
            
            // Gemini Vision API'ye gönder
            $result = $this->callVisionAPI($imageData);
            
            if ($result['success']) {
                return $this->parseVisionResult($result['text']);
            }
            
            throw new Exception('Görsel analiz edilemedi');
            
        } catch (Exception $e) {
            Log::error('Image Recognition Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'Görsel analiz edilemedi: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Görseli base64'e çevir
     */
    private function encodeImage(string $imagePath): ?array
    {
        try {
            if (!file_exists($imagePath)) {
                return null;
            }
            
            $imageContent = file_get_contents($imagePath);
            $base64 = base64_encode($imageContent);
            
            // MIME type belirle
            $mimeType = mime_content_type($imagePath);
            
            return [
                'data' => $base64,
                'mime_type' => $mimeType
            ];
            
        } catch (Exception $e) {
            Log::error('Image Encode Error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Gemini Vision API'ye istek at
     */
    private function callVisionAPI(array $imageData): array
    {
        try {
            $url = "{$this->baseUrl}/gemini-2.5-flash:generateContent?key={$this->apiKey}";
            
            $prompt = "Bu ürün görselini analiz et ve şu bilgileri JSON formatında ver:\n\n" .
                     "{\n" .
                     '  "category": "Kategori adı (Akıllı Telefon, Dizüstü Bilgisayar, Tablet, vb.)",\n' .
                     '  "product_name": "Tahmin edilen ürün adı",\n' .
                     '  "brand": "Marka (varsa)",\n' .
                     '  "features": ["özellik1", "özellik2", "özellik3"],\n' .
                     '  "color": "Renk",\n' .
                     '  "confidence": 0.95\n' .
                     "}\n\n" .
                     "Sadece JSON döndür, başka açıklama ekleme.";
            
            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                            [
                                'inline_data' => [
                                    'mime_type' => $imageData['mime_type'],
                                    'data' => $imageData['data']
                                ]
                            ]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.4,
                    'maxOutputTokens' => 1024,
                ]
            ];
            
            $response = Http::timeout(30)->post($url, $payload);
            
            if ($response->successful()) {
                $data = $response->json();
                $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                
                return [
                    'success' => true,
                    'text' => trim($text)
                ];
            }
            
            throw new Exception('Vision API error: ' . $response->status());
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * AI yanıtını parse et
     */
    private function parseVisionResult(string $aiResponse): array
    {
        try {
            // JSON'u temizle
            $cleaned = preg_replace('/```json\s*|\s*```/', '', $aiResponse);
            $cleaned = trim($cleaned);
            
            $data = json_decode($cleaned, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('JSON parse error: ' . json_last_error_msg());
            }
            
            return [
                'success' => true,
                'category' => $data['category'] ?? 'Bilinmiyor',
                'product_name' => $data['product_name'] ?? 'Tespit edilemedi',
                'brand' => $data['brand'] ?? null,
                'features' => $data['features'] ?? [],
                'color' => $data['color'] ?? null,
                'confidence' => (float)($data['confidence'] ?? 0.0)
            ];
            
        } catch (Exception $e) {
            Log::error('Vision Parse Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'Sonuç işlenemedi'
            ];
        }
    }
}