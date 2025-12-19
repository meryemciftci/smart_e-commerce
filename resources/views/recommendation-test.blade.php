<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Test - Ürün Önerileri</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        .card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        h1 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            color: #7f8c8d;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }
        .form-group {
            flex: 1;
        }
        label {
            display: block;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        button {
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
            margin-right: 10px;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102,126,234,0.3);
        }
        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        button.secondary {
            background: #95a5a6;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .product-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
            cursor: pointer;
        }
        .product-card:hover {
            border-color: #667eea;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .product-card.viewed {
            border-color: #27ae60;
            background: #d4edda;
        }
        .product-name {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        .product-price {
            color: #e74c3c;
            font-size: 18px;
            font-weight: bold;
        }
        .recommendations {
            display: none;
        }
        .recommendations.show {
            display: block;
        }
        .recommendation-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }
        .recommendation-item h3 {
            color: #2c3e50;
            margin-bottom: 5px;
        }
        .recommendation-item .price {
            color: #e74c3c;
            font-size: 20px;
            font-weight: bold;
            margin: 5px 0;
        }
        .recommendation-item .reason {
            color: #7f8c8d;
            font-size: 14px;
            font-style: italic;
        }
        .ai-suggestion {
            background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            border: 2px solid #667eea;
        }
        .ai-suggestion h3 {
            color: #667eea;
            margin-bottom: 10px;
        }
        .loading {
            text-align: center;
            padding: 20px;
            display: none;
        }
        .loading.show { display: block; }
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            background: #667eea;
            color: white;
            border-radius: 12px;
            font-size: 12px;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Kullanıcı Seçimi -->
        <div class="card">
            <h1>🎯 AI Ürün Öneri Sistemi</h1>
            <p class="subtitle">Kullanıcı davranışlarına göre akıllı ürün önerileri</p>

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

            <button onclick="getRecommendations()">🔮 Önerileri Getir</button>
            <button onclick="getAISuggestion()" class="secondary">🤖 AI Önerisi Al</button>
        </div>

        <!-- Ürünler -->
        <div class="card">
            <h2>🛍️ Mevcut Ürünler <span class="badge">Tıklayarak görüntüle</span></h2>
            <div class="product-grid" id="productGrid"></div>
        </div>

        <!-- Öneriler -->
        <div class="card recommendations" id="recommendations">
            <h2>✨ Sizin İçin Öneriler</h2>
            <div class="loading" id="loading">
                <div class="spinner"></div>
                <p style="margin-top:10px; color:#7f8c8d;">AI düşünüyor...</p>
            </div>
            <div id="recommendationList"></div>
            <div id="aiSuggestion"></div>
        </div>
    </div>

    <script>
        let viewedProducts = [];

        // Sayfa yüklendiğinde ürünleri getir
        window.onload = function() {
            loadProducts();
        };

        // Ürünleri yükle
        async function loadProducts() {
            // Gerçek API çağrısı yerine test verisi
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
                card.onclick = () => trackView(product.id, product.name);
                card.innerHTML = `
                    <div class="product-name">${product.name}</div>
                    <div class="product-price">${product.price.toLocaleString('tr-TR')} ₺</div>
                `;
                grid.appendChild(card);
            });
        }

        // Ürün görüntüleme kaydı
        async function trackView(productId, productName) {
            const userId = document.getElementById('userId').value;

            try {
                const response = await fetch('/api/ai/track-view', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        user_id: parseInt(userId),
                        product_id: productId
                    })
                });

                if (response.ok) {
                    viewedProducts.push(productId);
                    
                    // Ürünü vurgula
                    const cards = document.querySelectorAll('.product-card');
                    cards[productId - 1].classList.add('viewed');
                    
                    alert(`✅ "${productName}" görüntülenmiş olarak kaydedildi!`);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        // Önerileri getir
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
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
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
                    list.innerHTML = '<p>Henüz öneri yok. Birkaç ürüne göz atın!</p>';
                }
            } catch (error) {
                loading.classList.remove('show');
                list.innerHTML = '<p style="color:red;">Hata: ' + error.message + '</p>';
            }
        }

        // AI önerisi al
        async function getAISuggestion() {
            const userId = document.getElementById('userId').value;
            const loading = document.getElementById('loading');
            const suggestions = document.getElementById('aiSuggestion');

            loading.classList.add('show');

            try {
                const response = await fetch('/api/ai/ai-suggestion', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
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
                suggestions.innerHTML = '<p style="color:red;">Hata: ' + error.message + '</p>';
            }
        }
    </script>
</body>
</html>