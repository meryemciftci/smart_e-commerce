@extends('admin.layout')

@section('title', 'Açıklama Üret')
@section('page-title', '✨ AI Açıklama Üretici')
@section('page-subtitle', 'Ürün bilgilerini girin, AI sizin için profesyonel açıklama oluştursun')

@section('content')
<style>
    .form-card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 2.5rem;
        max-width: 800px;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        color: #0f172a;
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.2s;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    .btn {
        padding: 0.875rem 2rem;
        background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
    }

    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .result-card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 2rem;
        margin-top: 2rem;
        display: none;
    }

    .result-card.show {
        display: block;
    }

    .result-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .result-header h3 {
        color: #0f172a;
        font-size: 1.25rem;
    }

    .badge {
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }

    .result-content {
        color: #475569;
        line-height: 1.8;
        font-size: 0.95rem;
    }

    .loading {
        text-align: center;
        padding: 2rem;
        display: none;
    }

    .loading.show {
        display: block;
    }

    .spinner {
        border: 3px solid #f3f4f6;
        border-top: 3px solid #3b82f6;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 0.8s linear infinite;
        margin: 0 auto 1rem;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .info-box {
        background: #f0f9ff;
        padding: 1.25rem;
        border-radius: 10px;
        margin-top: 2rem;
        border-left: 4px solid #3b82f6;
    }

    .info-box h4 {
        color: #1e40af;
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
    }

    .info-box ul {
        color: #64748b;
        font-size: 0.875rem;
        line-height: 1.6;
        margin-left: 1.25rem;
    }
</style>

<div class="form-card">
    <div class="form-row">
        <div class="form-group">
            <label>Ürün Adı *</label>
            <input type="text" id="productName" placeholder="Örn: iPhone 15 Pro">
        </div>

        <div class="form-group">
            <label>Kategori *</label>
            <input type="text" id="category" placeholder="Örn: Akıllı Telefon">
        </div>
    </div>

    <div class="form-group">
        <label>Fiyat (₺)</label>
        <input type="number" id="price" placeholder="0.00" min="0" step="0.01">
    </div>

    <button class="btn" onclick="generateDescription()" id="generateBtn">
        ✨ AI ile Açıklama Üret
    </button>

    <div class="loading" id="loading">
        <div class="spinner"></div>
        <p style="color:#64748b;">AI düşünüyor...</p>
    </div>
</div>

<div class="result-card" id="resultCard">
    <div class="result-header">
        <h3>✅ Üretilen Açıklama</h3>
        <span class="badge badge-success" id="source">AI Üretildi</span>
    </div>
    <div class="result-content" id="description"></div>
</div>

<div class="info-box">
    <h4>💡 Nasıl Çalışır?</h4>
    <ul>
        <li>Ürün adı, kategori ve fiyat bilgilerini girin</li>
        <li>AI, bu bilgilere dayanarak SEO uyumlu ve satış odaklı açıklama oluşturur</li>
        <li>Üretilen açıklamayı doğrudan ürün sayfanızda kullanabilirsiniz</li>
    </ul>
</div>

<script>
    async function generateDescription() {
        const productName = document.getElementById('productName').value;
        const category = document.getElementById('category').value;
        const price = document.getElementById('price').value;

        if (!productName || !category) {
            alert('Lütfen en az ürün adı ve kategori bilgilerini girin!');
            return;
        }

        const generateBtn = document.getElementById('generateBtn');
        const loading = document.getElementById('loading');
        const resultCard = document.getElementById('resultCard');

        generateBtn.disabled = true;
        loading.classList.add('show');
        resultCard.classList.remove('show');

        try {
            const response = await fetch('/api/ai/generate-description', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    name: productName,
                    category: category,
                    price: price || '0'
                })
            });

            const data = await response.json();

            loading.classList.remove('show');
            generateBtn.disabled = false;

            if (data.success) {
                document.getElementById('description').textContent = data.description;
                document.getElementById('source').textContent = data.source === 'gemini' ? '🤖 AI Üretildi' : '📝 Şablon';
                resultCard.classList.add('show');
            } else {
                alert('❌ Açıklama üretilemedi: ' + (data.error || 'Bilinmeyen hata'));
            }
        } catch (error) {
            loading.classList.remove('show');
            generateBtn.disabled = false;
            alert('❌ Hata: ' + error.message);
        }
    }
</script>
@endsection