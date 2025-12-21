@extends('admin.layout')

@section('title', 'Görsel Tanıma')
@section('page-title', '📸 AI Görsel Tanıma')
@section('page-subtitle', 'Ürün görsellerini AI ile otomatik analiz edin')

@section('content')
<style>
    .upload-card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 2.5rem;
        max-width: 900px;
    }

    .upload-area {
        border: 3px dashed #cbd5e1;
        border-radius: 12px;
        padding: 4rem 2.5rem;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.3s;
    }

    .upload-area:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .upload-area.dragover {
        background: #eff6ff;
        border-color: #3b82f6;
        transform: scale(1.02);
    }

    .upload-icon {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        opacity: 0.7;
    }

    .upload-text {
        font-size: 1.125rem;
        color: #475569;
        margin-bottom: 0.75rem;
        font-weight: 500;
    }

    .upload-hint {
        font-size: 0.875rem;
        color: #64748b;
    }

    input[type="file"] {
        display: none;
    }

    .preview-area {
        display: none;
        text-align: center;
        margin-top: 2rem;
    }

    .preview-area.show {
        display: block;
    }

    .preview-image {
        max-width: 100%;
        max-height: 400px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        margin-bottom: 1.5rem;
    }

    .buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 1.5rem;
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

    .btn-secondary {
        background: #94a3b8;
    }

    .loading {
        text-align: center;
        padding: 2.5rem;
        display: none;
    }

    .loading.show { display: block; }

    .spinner {
        border: 4px solid #f3f4f6;
        border-top: 4px solid #3b82f6;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin: 0 auto 1.25rem;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .result {
        margin-top: 2rem;
        display: none;
    }

    .result.show { display: block; }

    .result h2 {
        color: #0f172a;
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
    }

    .result-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.25rem;
        margin-top: 1.5rem;
    }

    .result-item {
        background: #f8fafc;
        padding: 1.5rem;
        border-radius: 10px;
        border-left: 4px solid #3b82f6;
    }

    .result-label {
        font-size: 0.75rem;
        color: #64748b;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 0.5rem;
        letter-spacing: 0.5px;
    }

    .result-value {
        font-size: 1.25rem;
        color: #0f172a;
        font-weight: 700;
    }

    .result-value.highlight {
        color: #3b82f6;
        font-size: 1.5rem;
    }

    .features-list {
        list-style: none;
        padding: 0;
    }

    .features-list li {
        background: white;
        padding: 0.75rem 1rem;
        margin: 0.5rem 0;
        border-radius: 6px;
        border-left: 3px solid #10b981;
        font-size: 0.9rem;
    }

    .confidence-bar {
        background: #e5e7eb;
        height: 30px;
        border-radius: 15px;
        overflow: hidden;
        margin-top: 0.75rem;
    }

    .confidence-fill {
        background: linear-gradient(90deg, #10b981, #059669);
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 0.875rem;
        transition: width 1s ease;
    }

    .error {
        background: #fef2f2;
        color: #991b1b;
        padding: 1.25rem;
        border-radius: 8px;
        margin-top: 1.5rem;
        display: none;
        border-left: 4px solid #ef4444;
    }

    .error.show { display: block; }

    .info-box {
        background: #f0f9ff;
        padding: 1.25rem;
        border-radius: 10px;
        margin-top: 2rem;
        border-left: 4px solid #3b82f6;
    }

    .info-box h3 {
        color: #1e40af;
        margin-bottom: 0.75rem;
        font-size: 1rem;
    }

    .info-box p {
        color: #64748b;
        font-size: 0.875rem;
        line-height: 1.6;
    }
</style>

<div class="upload-card">
    <!-- Upload Area -->
    <div class="upload-area" id="uploadArea">
        <div class="upload-icon">📷</div>
        <div class="upload-text">Ürün görselini buraya sürükle bırak</div>
        <div class="upload-hint">veya tıklayarak dosya seç (JPEG, PNG, GIF - Max 5MB)</div>
        <input type="file" id="imageInput" accept="image/jpeg,image/png,image/jpg,image/gif">
    </div>

    <!-- Preview Area -->
    <div class="preview-area" id="previewArea">
        <img id="previewImage" class="preview-image" src="" alt="Preview">
        <div class="buttons">
            <button class="btn" id="analyzeBtn">🔍 Görseli Analiz Et</button>
            <button class="btn btn-secondary" id="resetBtn">🔄 Yeni Görsel Yükle</button>
        </div>
    </div>

    <!-- Loading -->
    <div class="loading" id="loading">
        <div class="spinner"></div>
        <p style="color:#64748b; font-size:1rem;">AI görseli analiz ediyor...</p>
    </div>

    <!-- Error -->
    <div class="error" id="error"></div>

    <!-- Results -->
    <div class="result" id="result">
        <h2>✨ Analiz Sonucu</h2>
        
        <div class="result-grid">
            <div class="result-item">
                <div class="result-label">Kategori</div>
                <div class="result-value highlight" id="category">-</div>
            </div>
            
            <div class="result-item">
                <div class="result-label">Ürün Adı</div>
                <div class="result-value" id="productName">-</div>
            </div>
            
            <div class="result-item">
                <div class="result-label">Marka</div>
                <div class="result-value" id="brand">-</div>
            </div>
            
            <div class="result-item">
                <div class="result-label">Renk</div>
                <div class="result-value" id="color">-</div>
            </div>
        </div>

        <div style="margin-top:2rem;">
            <div class="result-label">Güven Skoru</div>
            <div class="confidence-bar">
                <div class="confidence-fill" id="confidenceFill" style="width:0%">0%</div>
            </div>
        </div>

        <div style="margin-top:2rem;">
            <div class="result-label">Tespit Edilen Özellikler</div>
            <ul class="features-list" id="featuresList"></ul>
        </div>
    </div>

    <!-- Info Box -->
    <div class="info-box">
        <h3>💡 İpuçları</h3>
        <p>
            • Ürünün net ve iyi aydınlatılmış fotoğrafını kullanın<br>
            • Arka plan sade olsun, ürün odakta olsun<br>
            • Birden fazla ürün varsa tek tek yükleyin<br>
            • AI akıllı telefon, laptop, tablet gibi teknoloji ürünlerinde daha başarılıdır
        </p>
    </div>
</div>

<script>
    const uploadArea = document.getElementById('uploadArea');
    const imageInput = document.getElementById('imageInput');
    const previewArea = document.getElementById('previewArea');
    const previewImage = document.getElementById('previewImage');
    const analyzeBtn = document.getElementById('analyzeBtn');
    const resetBtn = document.getElementById('resetBtn');
    const loading = document.getElementById('loading');
    const result = document.getElementById('result');
    const error = document.getElementById('error');

    let selectedFile = null;

    uploadArea.addEventListener('click', () => imageInput.click());

    imageInput.addEventListener('change', (e) => handleFile(e.target.files[0]));

    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        handleFile(e.dataTransfer.files[0]);
    });

    function handleFile(file) {
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('Lütfen bir görsel dosyası seçin!');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Dosya boyutu 5MB\'dan küçük olmalı!');
            return;
        }

        selectedFile = file;

        const reader = new FileReader();
        reader.onload = (e) => {
            previewImage.src = e.target.result;
            uploadArea.style.display = 'none';
            previewArea.classList.add('show');
            result.classList.remove('show');
            error.classList.remove('show');
        };
        reader.readAsDataURL(file);
    }

    analyzeBtn.addEventListener('click', async () => {
        if (!selectedFile) return;

        loading.classList.add('show');
        result.classList.remove('show');
        error.classList.remove('show');
        analyzeBtn.disabled = true;

        const formData = new FormData();
        formData.append('image', selectedFile);

        try {
            const response = await fetch('/api/ai/analyze-image', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            });

            const data = await response.json();

            loading.classList.remove('show');
            analyzeBtn.disabled = false;

            if (data.success) {
                displayResults(data);
            } else {
                error.textContent = data.error || 'Bir hata oluştu';
                error.classList.add('show');
            }

        } catch (err) {
            loading.classList.remove('show');
            analyzeBtn.disabled = false;
            error.textContent = 'Bağlantı hatası: ' + err.message;
            error.classList.add('show');
        }
    });

    function displayResults(data) {
        document.getElementById('category').textContent = data.category || '-';
        document.getElementById('productName').textContent = data.product_name || '-';
        document.getElementById('brand').textContent = data.brand || 'Tespit edilemedi';
        document.getElementById('color').textContent = data.color || '-';

        const confidence = Math.round((data.confidence || 0) * 100);
        const fill = document.getElementById('confidenceFill');
        setTimeout(() => {
            fill.style.width = confidence + '%';
            fill.textContent = confidence + '%';
        }, 100);

        const featuresList = document.getElementById('featuresList');
        featuresList.innerHTML = '';
        
        if (data.features && data.features.length > 0) {
            data.features.forEach(feature => {
                const li = document.createElement('li');
                li.textContent = feature;
                featuresList.appendChild(li);
            });
        } else {
            featuresList.innerHTML = '<li>Özellik tespit edilemedi</li>';
        }

        result.classList.add('show');
    }

    resetBtn.addEventListener('click', () => {
        selectedFile = null;
        imageInput.value = '';
        previewArea.classList.remove('show');
        uploadArea.style.display = 'block';
        result.classList.remove('show');
        error.classList.remove('show');
    });
</script>
@endsection