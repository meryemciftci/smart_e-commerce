<?php

namespace App\Services\AI;

use App\Services\AI\GeminiService;
use Exception;

class SentimentAnalysisService extends BaseAIService
{
    private $gemini;
    
    public function __construct()
    {
        // parent::__construct();
        $this->gemini = new GeminiService();
    }
    
    /**
     * Tek bir yorumu analiz et
     */
    public function analyze(string $reviewText): array
    {
        try {
            // Prompt oluştur
            $prompt = $this->buildAnalysisPrompt($reviewText);
            $systemInstruction = 'Sen bir sentiment analiz uzmanısın. Türkçe yorumları analiz edip pozitif, negatif veya nötr olarak sınıflandırıyorsun.';
            
            // Gemini'ye gönder
            $result = $this->gemini->generateText($prompt, $systemInstruction);
            
            if ($result['success']) {
                // Yanıtı parse et
                return $this->parseAnalysisResult($result['text'], $reviewText);
            }
            
            throw new Exception('Gemini analysis failed');
            
        } catch (Exception $e) {
            \Log::error('Sentiment Analysis Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'Analiz yapılamadı: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Analiz için prompt oluştur
     */
    private function buildAnalysisPrompt(string $text): string
    {
        return "Aşağıdaki ürün yorumunu analiz et ve sonucu JSON formatında döndür:\n\n" .
               "Yorum: \"{$text}\"\n\n" .
               "Döndürmen gereken JSON formatı:\n" .
               "{\n" .
               "  \"sentiment\": \"positive/neutral/negative\",\n" .
               "  \"score\": 0.75,\n" .
               "  \"reason\": \"Kısa açıklama\"\n" .
               "}\n\n" .
               "Sadece JSON döndür, başka açıklama ekleme.";
    }
    
    /**
     * AI yanıtını parse et
     */
    private function parseAnalysisResult(string $aiResponse, string $originalText): array
    {
        try {
            // JSON'u temizle (markdown kod bloğu varsa)
            $cleaned = preg_replace('/```json\s*|\s*```/', '', $aiResponse);
            $cleaned = trim($cleaned);
            
            $data = json_decode($cleaned, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('JSON parse error');
            }
            
            return [
                'success' => true,
                'sentiment' => $data['sentiment'] ?? 'neutral',
                'score' => (float)($data['score'] ?? 0.0),
                'reason' => $data['reason'] ?? '',
                'original_text' => $originalText
            ];
            
        } catch (Exception $e) {
            // Parse başarısız - basit analiz yap
            return $this->simpleSentimentAnalysis($originalText);
        }
    }
    
    /**
     * Basit kelime bazlı analiz (fallback)
     */
    private function simpleSentimentAnalysis(string $text): array
    {
        $textLower = mb_strtolower($text, 'UTF-8');
        
        $positiveWords = ['harika', 'mükemmel', 'süper', 'muhteşem', 'kaliteli', 
                          'güzel', 'beğendim', 'tavsiye', 'çok iyi', 'hızlı', 'başarılı'];
        
        $negativeWords = ['kötü', 'berbat', 'rezalet', 'vasat', 'sorunlu', 
                          'bozuk', 'beğenmedim', 'kırık', 'yavaş', 'pahalı', '安arette'];
        
        $positiveCount = 0;
        $negativeCount = 0;
        
        foreach ($positiveWords as $word) {
            if (strpos($textLower, $word) !== false) {
                $positiveCount++;
            }
        }
        
        foreach ($negativeWords as $word) {
            if (strpos($textLower, $word) !== false) {
                $negativeCount++;
            }
        }
        
        if ($positiveCount > $negativeCount) {
            $sentiment = 'positive';
            $score = min(1.0, 0.5 + ($positiveCount * 0.15));
        } elseif ($negativeCount > $positiveCount) {
            $sentiment = 'negative';
            $score = max(-1.0, -0.5 - ($negativeCount * 0.15));
        } else {
            $sentiment = 'neutral';
            $score = 0.0;
        }
        
        return [
            'success' => true,
            'sentiment' => $sentiment,
            'score' => round($score, 2),
            'reason' => 'Basit kelime analizi',
            'original_text' => $text
        ];
    }
}