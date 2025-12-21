@extends('admin.layout')

@section('title', 'Kategori Yönetimi')
@section('page-title', 'Kategori Yönetimi')
@section('page-subtitle', 'Tüm kategorilerinizi görüntüleyin ve yönetin')

@section('content')
<style>
    .content-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .card-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-header h2 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #0f172a;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th {
        background: #f8fafc;
        padding: 1rem;
        text-align: left;
        color: #64748b;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
    }

    table td {
        padding: 1rem;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        font-size: 0.95rem;
    }

    table tr:hover {
        background: #f8fafc;
    }

    .btn {
        display: inline-block;
        padding: 0.625rem 1.25rem;
        background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        color: #fff;
        text-decoration: none;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
    }

    .btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .btn-sm {
        padding: 0.5rem 1rem;
        font-size: 0.8125rem;
    }

    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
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

    .badge-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .badge-info {
        background: #dbeafe;
        color: #1e40af;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: #64748b;
    }

    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    .tooltip-wrapper {
        display: inline-block;
        position: relative;
    }

    .tooltip-wrapper .tooltip-text {
        visibility: hidden;
        position: absolute;
        bottom: 125%;
        left: 50%;
        transform: translateX(-50%);
        background: #1e293b;
        color: white;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        white-space: nowrap;
        z-index: 1000;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .tooltip-wrapper .tooltip-text::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 5px solid transparent;
        border-top-color: #1e293b;
    }

    .tooltip-wrapper:hover .tooltip-text {
        visibility: visible;
        opacity: 1;
    }
</style>

<div class="content-card">
    <div class="card-header">
        <h2>Tüm Kategoriler ({{ $categories->total() }})</h2>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-success">+ Yeni Kategori Ekle</a>
    </div>

    @if($categories->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kategori Adı</th>
                    <th>Slug</th>
                    <th>Ürün Sayısı</th>
                    <th>Durum</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                    <td><strong>#{{ $category->id }}</strong></td>
                    <td><strong>{{ $category->name }}</strong></td>
                    <td><code style="background:#f1f5f9; padding:0.25rem 0.5rem; border-radius:4px;">{{ $category->slug }}</code></td>
                    <td>
                        <span class="badge badge-info">{{ $category->products_count }} ürün</span>
                    </td>
                    <td>
                        @if($category->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Pasif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm">Düzenle</a>
                        
                        @if($category->products_count > 0)
                            <div class="tooltip-wrapper">
                                <button type="button" class="btn btn-sm btn-danger" style="opacity:0.5; cursor:not-allowed;" disabled>
                                    🔒 Sil
                                </button>
                                <span class="tooltip-text">
                                    Bu kategoride {{ $category->products_count }} ürün var, silinemez!
                                </span>
                            </div>
                        @else
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Bu kategoriyi silmek istediğinize emin misiniz?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Sil</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="padding: 1.5rem;">
            {{ $categories->links() }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">📁</div>
            <h3>Henüz kategori eklenmemiş</h3>
            <p style="margin: 0.5rem 0 1.5rem;">İlk kategorinizi ekleyerek başlayın!</p>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-success">+ Yeni Kategori Ekle</a>
        </div>
    @endif
</div>
@endsection