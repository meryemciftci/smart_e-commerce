@extends('admin.layout')

@section('title', 'Öneri Sistemi')
@section('page-title', '🎯 AI Ürün Öneri Sistemi')
@section('page-subtitle', 'Kullanıcı davranışlarına göre kişiselleştirilmiş ürün önerileri')

@section('content')
<style>
    .content-card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        color: #0f172a;
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }

    input, select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.2s;
    }

    input:focus, select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .btn {
        padding: 0.875rem 1.5rem;
        background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        margin-right: 0.75rem;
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

    .btn-secondary {
        background: #94a3b8;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .product-card {
        background: #f8fafc;
        padding: 1.25rem;
        border-radius: 10px;
        border: 2px solid #e2e8f0;
        transition: all 0.3s;
        cursor: pointer;
        text-align: center;
    }

    .product-card:hover {
        border-color: #3b82f6;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .product-card.viewed {
        border-color: #10b981;
        background: #d1fae5;
    }

    .product-icon {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
    }

    .product-name {
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .product-price {
        color: #3b82f6;
        font-size: 1.125rem;
        font-weight: 700;
    }

    .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: #3b82f6;
        color: white;
        border-radius: 12px;
        font-size: 0.75rem;
        margin-left: 0.5rem;
    }

    .recommendations {
        display: none;
    }

    .recommendations.show {
        display: block;
    }

    .recommendation-item {
        background: #f8fafc;
        padding: 1.5rem;
        border-radius: 10px;
        margin-bottom: 1rem;
        border-left: 4px solid #3b82f6;
        transition: all 0.3s;
    }

    .recommendation-item:hover {
        transform: translateX(4px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .recommendation-item h3 {
        color: #0f172a;
        margin-bottom: 0.5rem;
        font-size: 1.125rem;
    }

    .recommendation-item .price {
        color: #3b82f6;
        font-size: 1.25rem;
        font-weight: 700;
        margin: 0.5rem 0;
    }

    .recommendation-item .reason {
        color: #64748b;
        font-size: 0.875rem;
        font-style: italic;
    }

    .ai-suggestion {
        background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
        padding: 1.5rem;
        border-radius: 10px;
        margin-top: 1.5rem;
        border: 2px solid #3b82f6;
    }

    .ai-suggestion h3 {
        color: #1e40af;
        margin-bottom: 0.75rem;
        font-size: 1.125rem;
    }

    .ai-suggestion p {
        color: #475569;
        line-height: 1.7;
    }

    .loading {
        text-align: center;
        padding: 2rem;
        display: none;
    }

    .loading.show { display: block; }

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

    .info-box p {
        color: #64748b;
        font-size: 0.875rem;
        line-height: 1.6;
    }
</style>

<div class="content-card">
    <div class="form-row">
        <div class="form-group">
            <label>Test Kullanıcı ID</label>
            <input type="number" id="userId" value="1" min="1">
        </div>
        <div class="form-group">
            <label>Öneri Sayısı</label>
            <select id="limit">
                <option value="5">5 ürün</option>
                <option value="10" selected>10 ürün</option>
                <option value="15">15 ürün</option>
            </select>
        </div>
    </div>

    <button class="btn" onclick="getRecommendations()">🔮 Önerileri Getir</button>
    <button class="btn btn-secondary" onclick="getAISuggestion()">🤖 AI Önerisi Al</button>
</div>

<div class="content-card">
    <h2 style="color:#0f172a; margin-bottom:1rem;">🛍️ Mevcut Ürünler <span class="badge">Tıklayarak görüntüle</span></h2>
    <div class="products-grid" id="productGrid"></div>
</div>

<div class="content-card recommendations" id="recommendations">
    <h2 style="color:#0f172a; margin-bottom:1.5rem;">✨ Sizin İçin Öneriler</h2>
    
    <div class="loading" id="loading">
        <div class="spinner"></div>
        <p style="color:#64748b;">AI öneriler hazırlıyor...</p>
    </div>
    
    <div id="recommendationList"></div>
    <div id="aiSuggestion"></div>
</div>

<div class="info-box">
    <h4>💡 Nasıl Çalışır?</h4>
    <p>
        1. Ürünlere tıklayarak "görüntüleme" simüle edin<br>
        2. AI, görüntülediğiniz ürünlere göre benzer ürünler önerir<br>
        3. Favori kategorilerinizden ve popüler ürünlerden öneriler sunar<br>
        4. "AI Önerisi Al" ile kişiselleştirilmiş metin önerisi alın
    </p>
</div>

<script>
    let viewedProducts = [];

    window.onload = function() {
        loadProducts();
    };

    async function loadProducts() {
        const products = [
            {id: 1, name: 'iPhone 15 Pro', price: 45000},
            {id: 2, name: 'Samsung Galaxy S24', price: 38000},
            {id: 3, name: 'MacBook Pro M3', price: 85000},
            {id: 4, name: 'Dell XPS 15', price: 65000},
            {id: 5, name: 'iPad Pro 2024', price: 35000},
            {id: 6, name: 'PlayStation 5', price: 25000},
            {id: 7, name: 'Sony WH-1000XM5', price: 8500},
            {id: 8, name: 'AirPods Pro 2', price: 7000},
        ];

        const grid = document.getElementById('productGrid');
        grid.innerHTML = '';

        products.forEach(product => {
            const card = document.createElement('div');
            card.className = 'product-card';
            card.id = 'product-' + product.id;
            card.onclick = () => trackView(product.id, product.name);
            card.innerHTML = `
                <div class="product-icon">📦</div>
                <div class="product-name">${product.name}</div>
                <div class="product-price">${product.price.toLocaleString('tr-TR')} ₺</div>
            `;
            grid.appendChild(card);
        });
    }

    async function trackView(productId, productName) {
        const userId = document.getElementById('userId').value;

        try {
            const response = await fetch('/api/ai/track-view', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    user_id: parseInt(userId),
                    product_id: productId
                })
            });

            if (response.ok) {
                viewedProducts.push(productId);
                document.getElementById('product-' + productId).classList.add('viewed');
                alert(`✅ "${productName}" görüntülenmiş olarak kaydedildi!`);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    async function getRecommendations() {
        const userId = document.getElementById('userId').value;
        const limit = document.getElementById('limit').value;
        const loading = document.getElementById('loading');
        const recommendations = document.getElementById('recommendations');
        const list = document.getElementById('recommendationList');

        recommendations.classList.add('show');
        loading.classList.add('show');
        list.innerHTML = '';

        try {
            const response = await fetch('/api/ai/recommendations', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    user_id: parseInt(userId),
                    limit: parseInt(limit)
                })
            });

            const data = await response.json();
            loading.classList.remove('show');

            if (data.success && data.recommendations.length > 0) {
                data.recommendations.forEach(rec => {
                    const item = document.createElement('div');
                    item.className = 'recommendation-item';
                    item.innerHTML = `
                        <h3>${rec.name}</h3>
                        <div class="price">${rec.price.toLocaleString('tr-TR')} ₺</div>
                        <div class="reason">💡 ${rec.reason}</div>
                    `;
                    list.appendChild(item);
                });
            } else {
                list.innerHTML = '<p style="color:#64748b;">Henüz öneri yok. Birkaç ürüne göz atın!</p>';
            }
        } catch (error) {
            loading.classList.remove('show');
            list.innerHTML = '<p style="color:#ef4444;">Hata: ' + error.message + '</p>';
        }
    }

    async function getAISuggestion() {
        const userId = document.getElementById('userId').value;
        const loading = document.getElementById('loading');
        const suggestions = document.getElementById('aiSuggestion');
        const recommendations = document.getElementById('recommendations');

        recommendations.classList.add('show');
        loading.classList.add('show');
        suggestions.innerHTML = '';

        try {
            const response = await fetch('/api/ai/ai-suggestion', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    user_id: parseInt(userId),
                    context: 'Teknoloji ürünleri arıyorum'
                })
            });

            const data = await response.json();
            loading.classList.remove('show');

            if (data.success) {
                suggestions.innerHTML = `
                    <div class="ai-suggestion">
                        <h3>🤖 AI'nin Önerisi:</h3>
                        <p>${data.ai_suggestion}</p>
                    </div>
                `;
            }
        } catch (error) {
            loading.classList.remove('show');
            suggestions.innerHTML = '<p style="color:#ef4444;">Hata: ' + error.message + '</p>';
        }
    }
</script>
@endsection