<?php

namespace App\Services\AI\Contracts;

interface AIServiceInterface
{
    /**
     * AI servisini başlat
     */
    public function initialize(): void;

    /**
     * API bağlantısını test et
     */
    public function testConnection(): bool;
}