@extends('admin.layout')

@section('title', 'Ürün Düzenle')
@section('page-title', 'Ürün Düzenle: ' . $product->name)
@section('page-subtitle', 'Ürün bilgilerini güncelleyin')

@section('content')
<style>
    .form-card {
        background: white;
        padding: 2.5rem;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        max-width: 900px;
    }
    
    .info-badge {
        background: #dbeafe;
        padding: 1rem 1.25rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        border-left: 4px solid #3b82f6;
        font-size: 0.875rem;
        color: #1e40af;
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
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.95rem;
        font-family: inherit;
        transition: all 0.2s;
    }
    
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .checkbox-group input[type="checkbox"] {
        width: auto;
        margin: 0;
    }
    
    .btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.3s;
        border: none;
        cursor: pointer;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
    }
    
    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }
    
    .btn-secondary {
        background: #94a3b8;
        margin-left: 0.75rem;
    }
    
    .btn-sm {
        padding: 0.5rem 1rem;
        font-size: 0.8125rem;
    }
    
    .error {
        color: #ef4444;
        font-size: 0.8125rem;
        margin-top: 0.375rem;
    }
    
    .ai-section {
        background: #f0f9ff;
        padding: 1.5rem;
        border-radius: 10px;
        margin: 2rem 0;
        border-left: 4px solid #3b82f6;
    }
    
    .ai-section h3 {
        color: #1e40af;
        margin-bottom: 1rem;
        font-size: 1.1rem;
    }
    
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>

<div class="form-card">
    <div class="info-badge">
        ℹ️ Ürün ID: #{{ $product->id }} | SKU: {{ $product->sku }}
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-row">
            <div class="form-group">
                <label>Ürün Adı *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label>Kategori *</label>
                <select name="category_id" required>
                    <option value="">Kategori Seçin</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- AI Özellikler -->
        <div class="ai-section">
            <h3>🤖 AI Destekli Özellikler</h3>
            
            <div class="form-group">
                <label>Mevcut Açıklamayı AI ile İyileştir</label>
                <button type="button" class="btn" onclick="improveDescription()" id="improveBtn">
                    ✨ AI ile İyileştir
                </button>
                <div id="improvingMsg" style="display:none; margin-top:0.75rem; color:#64748b;">
                    <div style="display:inline-block; width:16px; height:16px; border:2px solid #3b82f6; border-top-color:transparent; border-radius:50%; animation:spin 0.8s linear infinite;"></div>
                    AI düşünüyor...
                </div>
            </div>

            <div class="form-group">
                <label>Yeni Görsel Ekle ve AI ile Analiz Et</label>
                <input type="file" id="productImage" accept="image/*">
                <div id="imagePreview" style="display:none; margin-top:1rem;">
                    <img id="previewImg" style="max-width:200px; border-radius:8px; margin-bottom:1rem;">
                    <button type="button" class="btn btn-sm" onclick="analyzeImage()">
                        🔍 AI ile Analiz Et
                    </button>
                </div>
                <div id="aiAnalysisResult" style="margin-top:1rem; display:none;">
                    <div style="background:white; padding:1rem; border-radius:8px; border:1px solid #e5e7eb;">
                        <strong style="color:#059669;">✅ AI Analiz Sonucu:</strong>
                        <div id="aiSuggestions" style="margin-top:0.5rem;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Fiyat (₺) *</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0" step="0.01">
                @error('price')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label>Stok *</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0">
                @error('stock')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label>Kısa Açıklama</label>
            <textarea name="short_description" rows="2">{{ old('short_description', $product->short_description) }}</textarea>
            @error('short_description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Detaylı Açıklama</label>
            <textarea name="description" rows="5">{{ old('description', $product->description) }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <div class="checkbox-group">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                <label for="is_active" style="margin:0; font-weight:normal;">Ürünü aktif olarak yayınla</label>
            </div>
        </div>

        <div style="margin-top:2rem;">
            <button type="submit" class="btn btn-success">💾 Değişiklikleri Kaydet</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">İptal</a>
        </div>
    </form>
</div>

<script>
    document.getElementById('productImage')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
                document.getElementById('aiAnalysisResult').style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });

    async function analyzeImage() {
        const fileInput = document.getElementById('productImage');
        const file = fileInput.files[0];
        
        if (!file) {
            alert('Lütfen önce bir görsel seçin!');
            return;
        }

        const formData = new FormData();
        formData.append('image', file);

        try {
            const response = await fetch('/api/ai/analyze-image', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                let suggestions = `
                    <strong>AI Önerileri:</strong><br>
                    • Kategori: ${data.category}<br>
                    • Ürün: ${data.product_name || 'Tespit edilemedi'}<br>
                    • Marka: ${data.brand || 'Tespit edilemedi'}<br>
                    • Renk: ${data.color || 'Tespit edilemedi'}
                `;
                
                if (data.features && data.features.length > 0) {
                    suggestions += `<br>• Özellikler: ${data.features.join(', ')}`;
                }

                document.getElementById('aiSuggestions').innerHTML = suggestions;
                document.getElementById('aiAnalysisResult').style.display = 'block';
                
                alert('✅ AI analizi tamamlandı!');
            } else {
                alert('❌ AI analizi başarısız: ' + (data.error || 'Bilinmeyen hata'));
            }
        } catch (error) {
            alert('❌ Hata: ' + error.message);
        }
    }

    async function improveDescription() {
        const productName = document.querySelector('input[name="name"]').value;
        const categoryId = document.querySelector('select[name="category_id"]').value;
        const price = document.querySelector('input[name="price"]').value;

        if (!productName) {
            alert('Ürün adı gerekli!');
            return;
        }

        const categorySelect = document.querySelector('select[name="category_id"]');
        const categoryName = categorySelect.options[categorySelect.selectedIndex].text;

        const improveBtn = document.getElementById('improveBtn');
        const improvingMsg = document.getElementById('improvingMsg');
        
        improveBtn.disabled = true;
        improvingMsg.style.display = 'block';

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
                    category: categoryName,
                    price: price
                })
            });

            const data = await response.json();

            if (data.success) {
                document.querySelector('textarea[name="description"]').value = data.description;
                alert('✅ Açıklama AI ile iyileştirildi!');
            } else {
                alert('❌ İyileştirme yapılamadı: ' + (data.error || 'Bilinmeyen hata'));
            }
        } catch (error) {
            alert('❌ Hata: ' + error.message);
        } finally {
            improveBtn.disabled = false;
            improvingMsg.style.display = 'none';
        }
    }
</script>
@endsection