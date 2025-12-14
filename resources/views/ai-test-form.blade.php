<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Test - Ürün Açıklaması</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            color: #7f8c8d;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102,126,234,0.3);
        }
        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        .result {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            display: none;
        }
        .result.show {
            display: block;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .result h3 {
            color: #27ae60;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .result-text {
            color: #2c3e50;
            line-height: 1.8;
            font-size: 15px;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            background: #3498db;
            color: white;
            border-radius: 12px;
            font-size: 12px;
            margin-bottom: 10px;
        }
        .loading {
            text-align: center;
            padding: 20px;
            display: none;
        }
        .loading.show {
            display: block;
        }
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
        .error {
            background: #fee;
            color: #c00;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            display: none;
        }
        .error.show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🤖 AI Ürün Açıklama Oluşturucu</h1>
        <p class="subtitle">Ürün bilgilerini girin, AI sizin için açıklama oluştursun</p>

        <form id="aiForm">
            <div class="form-group">
                <label>Ürün Adı *</label>
                <input type="text" id="name" name="name" required placeholder="Örn: iPhone 15 Pro">
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" id="category" name="category" placeholder="Örn: Akıllı Telefon">
            </div>

            <div class="form-group">
                <label>Fiyat (TL)</label>
                <input type="number" id="price" name="price" placeholder="Örn: 45000">
            </div>

            <button type="submit" id="submitBtn">✨ Açıklama Oluştur</button>
        </form>

        <div class="loading" id="loading">
            <div class="spinner"></div>
            <p style="margin-top:10px; color:#7f8c8d;">AI düşünüyor...</p>
        </div>

        <div class="error" id="error"></div>

        <div class="result" id="result">
            <h3>✅ Açıklama Oluşturuldu</h3>
            <span class="badge" id="source"></span>
            <div class="result-text" id="description"></div>
        </div>
    </div>

    <script>
        document.getElementById('aiForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const submitBtn = document.getElementById('submitBtn');
            const loading = document.getElementById('loading');
            const result = document.getElementById('result');
            const error = document.getElementById('error');

            // Reset
            result.classList.remove('show');
            error.classList.remove('show');
            loading.classList.add('show');
            submitBtn.disabled = true;

            // Form data
            const formData = {
                name: document.getElementById('name').value,
                category: document.getElementById('category').value,
                price: document.getElementById('price').value
            };

            try {
                const response = await fetch('/api/ai/generate-description', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                loading.classList.remove('show');
                submitBtn.disabled = false;

                if (data.success) {
                    document.getElementById('description').innerHTML = data.description;
                    document.getElementById('source').textContent = 'Kaynak: ' + data.source;
                    result.classList.add('show');
                } else {
                    error.textContent = data.error || 'Bir hata oluştu';
                    error.classList.add('show');
                }

            } catch (err) {
                loading.classList.remove('show');
                submitBtn.disabled = false;
                error.textContent = 'Bağlantı hatası: ' + err.message;
                error.classList.add('show');
            }
        });
    </script>
</body>
</html>