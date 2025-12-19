<?php

use Illuminate\Support\Facades\Route;
use App\Services\AI\BaseAIService;
use App\Services\AI\ProductDescriptionService;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/sentiment-test', function () {
    return view('sentiment-test');
});
Route::get('/recommendation-test', function () {
    return view('recommendation-test');
});
Route::get('/test-ai', function () {
    $aiService = new BaseAIService();
    
    if ($aiService->testConnection()) {
        return 'OpenAI bağlantısı başarılı! ✅';
    } else {
        return 'OpenAI bağlantısı başarısız! ❌ (API key kontrol edin)';
    }
});

Route::get('/test-product-description', function () {
    $service = new \App\Services\AI\ProductDescriptionService();
    
    $productData = [
        'name' => 'iPhone 15 Pro',
        'category' => 'Akıllı Telefon',
        'price' => '45000'
    ];
    
    $result = $service->generate($productData);
    
    if ($result['success']) {
        return view('test-description', ['result' => $result]);
    } else {
        return '<div style="padding:20px; background:#fee; color:#c00; border-radius:8px;">
                    <h2>❌ Hata</h2>
                    <p>' . $result['error'] . '</p>
                </div>';
    }
});

Route::get('/ai-test', function () {
    return view('ai-test-form');
});

Route::get('/test-gemini-key', function () {
    $apiKey = config('services.gemini.api_key');
    
    echo "<h2>1️⃣ API Key Kontrolü:</h2>";
    echo "<p><strong>Key var mı?</strong> " . ($apiKey ? 'Evet ✅' : 'Hayır ❌') . "</p>";
    echo "<p><strong>Key başlangıcı:</strong> " . substr($apiKey, 0, 10) . "...</p>";
    echo "<hr>";
    
    // Mevcut modelleri listele
    echo "<h2>2️⃣ Kullanılabilir Modeller:</h2>";
    
    try {
        $url = "https://generativelanguage.googleapis.com/v1beta/models?key={$apiKey}";
        
        $response = \Illuminate\Support\Facades\Http::timeout(10)->get($url);
        
        if ($response->successful()) {
            $models = $response->json();
            
            echo "<p style='color:green;'><strong>✅ API Çalışıyor!</strong></p>";
            echo "<h3>Mevcut Modeller:</h3>";
            echo "<ul style='background:#f5f5f5; padding:20px;'>";
            
            foreach ($models['models'] ?? [] as $model) {
                $name = $model['name'] ?? 'N/A';
                $displayName = $model['displayName'] ?? 'N/A';
                $supportedMethods = implode(', ', $model['supportedGenerationMethods'] ?? []);
                
                echo "<li><strong>{$displayName}</strong><br>";
                echo "Name: <code>{$name}</code><br>";
                echo "Methods: {$supportedMethods}</li><br>";
            }
            
            echo "</ul>";
        } else {
            echo "<p style='color:red;'>Hata: " . $response->status() . "</p>";
            echo "<pre>" . $response->body() . "</pre>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color:red;'>Exception: " . $e->getMessage() . "</p>";
    }
});

Route::get('/last-error', function () {
    $logFile = storage_path('logs/laravel.log');
    
    if (file_exists($logFile)) {
        $content = file_get_contents($logFile);
        
        // Son ERROR satırlarını bul
        preg_match_all('/\[.*?\] local\.(ERROR|CRITICAL):.*?(?=\[|$)/s', $content, $matches);
        
        $lastErrors = array_slice($matches[0], -3); // Son 3 hata
        
        echo "<h2>Son Hatalar:</h2>";
        foreach ($lastErrors as $error) {
            echo "<div style='background:#fee; padding:15px; margin:10px 0; border-radius:5px;'>";
            echo "<pre style='white-space: pre-wrap; font-size:13px;'>" . htmlspecialchars($error) . "</pre>";
            echo "</div>";
        }
    }
});