@extends('admin.layout')

@section('title', 'Sentiment Analiz')
@section('page-title', '💬 AI Sentiment Analizi')
@section('page-subtitle', 'Müşteri yorumlarını AI ile analiz edin')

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

    textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.95rem;
        font-family: inherit;
        resize: vertical;
        min-height: 120px;
        transition: all 0.2s;
    }

    textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .char-counter {
        text-align: right;
        color: #64748b;
        font-size: 0.75rem;
        margin-top: 0.5rem;
    }

    .example-buttons {
        display: flex;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }

    .example-btn {
        padding: 0.5rem 1rem;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 0.8125rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .example-btn:hover {
        background: #e2e8f0;
        border-color: #cbd5e1;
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
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .result-header h3 {
        color: #0f172a;
        font-size: 1.25rem;
        margin-bottom: 1rem;
    }

    .sentiment-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
    }

    .sentiment-badge.positive {
        background: #d1fae5;
        color: #065f46;
    }

    .sentiment-badge.negative {
        background: #fee2e2;
        color: #991b1b;
    }

    .sentiment-badge.neutral {
        background: #f3f4f6;
        color: #4b5563;
    }

    .score-container {
        margin-top: 1.5rem;
    }

    .score-label {
        color: #64748b;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
    }

    .score-bar {
        background: #e5e7eb;
        height: 40px;
        border-radius: 20px;
        overflow: hidden;
        position: relative;
    }

    .score-fill {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        transition: all 0.8s ease;
        font-size: 0.9rem;
    }

    .score-fill.positive {
        background: linear-gradient(90deg, #10b981, #059669);
    }

    .score-fill.negative {
        background: linear-gradient(90deg, #ef4444, #dc2626);
    }

    .score-fill.neutral {
        background: linear-gradient(90deg, #94a3b8, #64748b);
    }

    .reason-box {
        background: #f8fafc;
        padding: 1.25rem;
        border-radius: 8px;
        margin-top: 1.5rem;
        border-left: 4px solid #3b82f6;
    }

    .reason-box h4 {
        color: #0f172a;
        font-size: 0.95rem;
        margin-bottom: 0.5rem;
    }

    .reason-box p {
        color: #64748b;
        line-height: 1.6;
        font-size: 0.9rem;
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
    <div class="form-group">
        <label>Örnek Yorumlar</label>
        <div class="example-buttons">
            <button class="example-btn" onclick="setExample('positive')">😊 Pozitif Örnek</button>
            <button class="example-btn" onclick="setExample('neutral')">😐 Nötr Örnek</button>
            <button class="example-btn" onclick="setExample('negative')">😞 Negatif Örnek</button>
        </div>
    </div>

    <div class="form-group">
        <label>Müşteri Yorumu *</label>
        <textarea id="reviewText" placeholder="Müşteri yorumunu buraya yazın..." maxlength="1000"></textarea>
        <div class="char-counter">
            <span id="charCount">0</span> / 1000 karakter
        </div>
    </div>

    <button class="btn" onclick="analyzeSentiment()" id="analyzeBtn">
        🔍 Yorumu Analiz Et
    </button>

    <div class="loading" id="loading">
        <div class="spinner"></div>
        <p style="color:#64748b;">AI yorumu analiz ediyor...</p>
    </div>
</div>

<div class="result-card" id="resultCard">
    <div class="result-header">
        <h3>✅ Analiz Sonucu</h3>
        <div id="sentimentBadge"></div>
    </div>

    <div class="score-container">
        <div class="score-label">Sentiment Skoru</div>
        <div class="score-bar">
            <div class="score-fill" id="scoreFill" style="width:0%"></div>
        </div>
    </div>

    <div class="reason-box">
        <h4>💡 Analiz Açıklaması</h4>
        <p id="reason"></p>
    </div>
</div>

<div class="info-box">
    <h4>💡 Nasıl Çalışır?</h4>
    <ul>
        <li>Müşteri yorumunu metin kutusuna yazın veya örnek butonlarından birini seçin</li>
        <li>AI, yorumun duygusal tonunu (pozitif, nötr, negatif) tespit eder</li>
        <li>-1.00 ile +1.00 arası bir skor verir (-1: Çok negatif, +1: Çok pozitif)</li>
        <li>Neden bu sonuca vardığını açıklar</li>
    </ul>
</div>

<script>
    const examples = {
        positive: 'Bu ürün gerçekten harika! Kalitesi çok iyi, hızlı kargo. Kesinlikle tavsiye ederim.',
        neutral: 'Ürün idare eder, fiyatına göre normal. Kargo biraz geç geldi ama sorun değil.',
        negative: 'Çok kötü bir deneyim. Ürün bozuk geldi, müşteri hizmetleri ilgilenmiyor. Asla önermem!'
    };

    const reviewTextarea = document.getElementById('reviewText');
    const charCount = document.getElementById('charCount');

    reviewTextarea.addEventListener('input', function() {
        charCount.textContent = this.value.length;
    });

    function setExample(type) {
        reviewTextarea.value = examples[type];
        charCount.textContent = examples[type].length;
    }

    async function analyzeSentiment() {
        const reviewText = reviewTextarea.value.trim();

        if (!reviewText || reviewText.length < 10) {
            alert('Lütfen en az 10 karakterlik bir yorum girin!');
            return;
        }

        const analyzeBtn = document.getElementById('analyzeBtn');
        const loading = document.getElementById('loading');
        const resultCard = document.getElementById('resultCard');

        analyzeBtn.disabled = true;
        loading.classList.add('show');
        resultCard.classList.remove('show');

        try {
            const response = await fetch('/api/ai/analyze-sentiment', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    review_text: reviewText
                })
            });

            const data = await response.json();

            loading.classList.remove('show');
            analyzeBtn.disabled = false;

            if (data.success) {
                displayResults(data);
            } else {
                alert('❌ Analiz yapılamadı: ' + (data.error || 'Bilinmeyen hata'));
            }
        } catch (error) {
            loading.classList.remove('show');
            analyzeBtn.disabled = false;
            alert('❌ Hata: ' + error.message);
        }
    }

    function displayResults(data) {
        const sentiment = data.sentiment;
        const score = parseFloat(data.score);
        const reason = data.reason;

        // Badge
        const badge = document.getElementById('sentimentBadge');
        const emoji = sentiment === 'positive' ? '😊' : (sentiment === 'negative' ? '😞' : '😐');
        const text = sentiment === 'positive' ? 'Pozitif' : (sentiment === 'negative' ? 'Negatif' : 'Nötr');
        badge.innerHTML = `<span class="sentiment-badge ${sentiment}">${emoji} ${text}</span>`;

        // Score
        const scoreFill = document.getElementById('scoreFill');
        const scorePercent = ((score + 1) / 2) * 100; // -1~1 to 0~100
        const scoreText = score >= 0 ? '+' + score.toFixed(2) : score.toFixed(2);
        
        scoreFill.className = 'score-fill ' + sentiment;
        setTimeout(() => {
            scoreFill.style.width = scorePercent + '%';
            scoreFill.textContent = scoreText;
        }, 100);

        // Reason
        document.getElementById('reason').textContent = reason;

        resultCard.classList.add('show');
    }
</script>
@endsection