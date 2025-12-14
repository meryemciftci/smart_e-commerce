<?php

namespace App\Services\AI;

use OpenAI\Laravel\Facades\OpenAI;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Exception;

class BaseAIService
{
    /**
     * API bağlantısını test et
     */
    public function testConnection(): bool
    {
        try {
            $result = OpenAI::models()->list();
            return true;
        } catch (Exception $e) {
            Log::error('OpenAI Connection Failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Hataları logla ve kullanıcı dostu mesaj döndür
     */
    protected function handleError(Exception $e, string $context = ''): string
    {
        // Hatayı logla
        Log::error('AI Service Error', [
            'context' => $context,
            'message' => $e->getMessage(),
            'time' => now()
        ]);

        // Kullanıcıya göster
        return 'AI işlemi şu anda gerçekleştirilemiyor. Lütfen daha sonra tekrar deneyin.';
    }

    /**
     * Cache kullanarak sonuç döndür (gereksiz API çağrılarını önler)
     */
    protected function getCached(string $key, callable $callback, int $minutes = 60)
    {
        return Cache::remember($key, now()->addMinutes($minutes), $callback);
    }
}