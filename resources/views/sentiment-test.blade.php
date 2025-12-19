<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Test - Sentiment Analysis</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 700px;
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
        textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            resize: vertical;
            min-height: 120px;
            transition: all 0.3s;
        }
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        .char-count {
            text-align: right;
            color: #7f8c8d;
            font-size: 12px;
            margin-top: 5px;
        }
        .examples {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .examples h3 {
            font-size: 14px;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .example-btn {
            display: inline-block;
            padding: 8px 15px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 5px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.2s;
        }
        .example-btn:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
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
        .result {
            margin-top: 30px;
            padding: 25px;
            border-radius: 10px;
            display: none;
            animation: slideIn 0.3s ease;
        }
        .result.show { display: block; }
        .result.positive { background: #d4edda; border-left: 5px solid #28a745; }
        .result.negative { background: #f8d7da; border-left: 5px solid #dc3545; }
        .result.neutral { background: #e2e3e5; border-left: 5px solid #6c757d; }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .result h3 {
            margin-bottom: 15px;
            font-size: 20px;
        }
        .sentiment-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .sentiment-badge.positive { background: #28a745; color: white; }
        .sentiment-badge.negative { background: #dc3545; color: white; }
        .sentiment-badge.neutral { background: #6c757d; color: white; }
        .score {
            font-size: 48px;
            font-weight: bold;
            margin: 15px 0;
        }
        .score.positive { color: #28a745; }
        .score.negative { color: #dc3545; }
        .score.neutral { color: #6c757d; }
        .reason {
            color: #495057;
            line-height: 1.6;
            margin-top: 10px;
        }
        .error {
            background: #fee;
            color: #c00;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            display: none;
        }
        .error.show { display: block; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎭 AI Sentiment Analiz</h1>
        <p class="subtitle">Ürün yorumlarını analiz edin, duygusal tonunu öğrenin</p>

        <div class="examples">
            <h3>📝 Örnek Yorumlar:</h3>
            <button class="example-btn" onclick="setExample('Bu ürünü aldım ve çok memnun kaldım! Kalitesi harika, herkese tavsiye ederim.')">😊 Pozitif</button>
            <button class="example-btn" onclick="setExample('Ürün fena değil ama beklediğim gibi olmadı. Fiyatına göre normal.')">😐 Nötr</button>
            <button class="example-btn" onclick="setExample('Paramın hakkını vermeyen bir ürün. İlk günden sorunlu çıktı, hiç memnun değilim.')">😞 Negatif</button>
        </div>

        <form id="sentimentForm">
            <div class="form-group">
                <label>Yorum Metni *</label>
                <textarea id="review_text" name="review_text" required placeholder="Analiz etmek istediğiniz yorumu buraya yazın..."></textarea>
                <div class="char-count"><span id="charCount">0</span> / 1000 karakter</div>
            </div>

            <button type="submit" id="submitBtn">🔍 Analiz Et</button>
        </form>

        <div class="loading" id="loading">
            <div class="spinner"></div>
            <p style="margin-top:10px; color:#7f8c8d;">AI analiz yapıyor...</p>
        </div>

        <div class="error" id="error"></div>

        <div class="result" id="result">
            <h3>Analiz Sonucu</h3>
            <span class="sentiment-badge" id="sentimentBadge"></span>
            <div class="score" id="score"></div>
            <div class="reason" id="reason"></div>
        </div>
    </div>

    <script>
        // Karakter sayacı
        const textarea = document.getElementById('review_text');
        const charCount = document.getElementById('charCount');
        
        textarea.addEventListener('input', () => {
            charCount.textContent = textarea.value.length;
        });

        // Örnek yorum set et
        function setExample(text) {
            textarea.value = text;
            charCount.textContent = text.length;
        }

        // Form submit
        document.getElementById('sentimentForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const submitBtn = document.getElementById('submitBtn');
            const loading = document.getElementById('loading');
            const result = document.getElementById('result');
            const error = document.getElementById('error');

            // Reset
            result.classList.remove('show', 'positive', 'negative', 'neutral');
            error.classList.remove('show');
            loading.classList.add('show');
            submitBtn.disabled = true;

            const formData = {
                review_text: textarea.value
            };

            try {
                const response = await fetch('/api/ai/analyze-sentiment', {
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
                    // Emoji seç
                    const emoji = {
                        'positive': '😊',
                        'negative': '😞',
                        'neutral': '😐'
                    }[data.sentiment] || '😐';

                    // Sentiment metni
                    const sentimentText = {
                        'positive': 'Pozitif',
                        'negative': 'Negatif',
                        'neutral': 'Nötr'
                    }[data.sentiment] || 'Nötr';

                    // Sonuçları göster
                    document.getElementById('sentimentBadge').textContent = emoji + ' ' + sentimentText;
                    document.getElementById('sentimentBadge').className = 'sentiment-badge ' + data.sentiment;
                    
                    document.getElementById('score').textContent = data.score.toFixed(2);
                    document.getElementById('score').className = 'score ' + data.sentiment;
                    
                    document.getElementById('reason').textContent = '💡 ' + data.reason;

                    result.className = 'result show ' + data.sentiment;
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