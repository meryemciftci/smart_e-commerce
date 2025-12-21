@extends('admin.layout')

@section('title', 'Yeni Kategori Ekle')
@section('page-title', 'Yeni Kategori Ekle')
@section('page-subtitle', 'Yeni kategori oluştur')

@section('content')
<style>
    .form-card {
        background: white;
        padding: 2.5rem;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        max-width: 700px;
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
    .form-group textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .form-group textarea {
        resize: vertical;
        min-height: 100px;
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
    
    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }
    
    .btn-secondary {
        background: #94a3b8;
        margin-left: 0.75rem;
    }
    
    .error {
        color: #ef4444;
        font-size: 0.8125rem;
        margin-top: 0.375rem;
    }
</style>

<div class="form-card">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label>Kategori Adı *</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Örn: Akıllı Telefon">
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Açıklama</label>
            <textarea name="description" rows="4" placeholder="Kategori hakkında kısa bilgi...">{{ old('description') }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <div class="checkbox-group">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                <label for="is_active" style="margin:0; font-weight:normal;">Kategoriyi aktif olarak yayınla</label>
            </div>
        </div>

        <div style="margin-top:2rem;">
            <button type="submit" class="btn btn-success">💾 Kategoriyi Kaydet</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">İptal</a>
        </div>
    </form>
</div>
@endsection