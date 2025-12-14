<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class GeminiService
{
    private $apiKey;
    private $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';
    
    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
    }
    
    /**
     * Gemini'ye metin gönder ve yanıt al
     */
    public function generateText(string $prompt, string $systemInstruction = ''): array
    {
        try {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$this->apiKey}";
            
            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $systemInstruction . "\n\n" . $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 8192,
                ]
            ];
            
            $response = Http::timeout(30)->post($url, $payload);
            
            if ($response->successful()) {
                $data = $response->json();

                
                // Yanıt kontrolü
                $candidates = $data['candidates'] ?? [];
                if (empty($candidates)) {
                    throw new Exception('No candidates in response');
                }
                
                $text = $candidates[0]['content']['parts'][0]['text'] ?? '';
                
                if (empty($text)) {
                    throw new Exception('Empty text in response');
                }
                
                return [
                    'success' => true,
                    'text' => trim($text),
                    'source' => 'gemini'
                ];
            }
            
            throw new Exception('Gemini API error: ' . $response->status());
            
        } catch (Exception $e) {
            Log::error('Gemini API Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}