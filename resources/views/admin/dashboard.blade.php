@extends('admin.layout')

@section('title', 'Dashboard')
@section('page-title', 'AI Yönetim Paneli')


@section('content')
<style>
    /* Modern Glassmorphism Stats */
    .stats-container {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
    }

    .stats-container::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .stats-header {
        color: white;
        margin-bottom: 1.5rem;
        position: relative;
        z-index: 1;
    }

    .stats-header h2 {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 0.375rem;
    }

    .stats-header p {
        font-size: 0.875rem;
        opacity: 0.9;
    }

    .stats-circles {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        position: relative;
        z-index: 1;
    }

    .stat-circle {
        text-align: center;
    }

    .circle-container {
        position: relative;
        width: 110px;
        height: 110px;
        margin: 0 auto 1rem;
    }

    .circle-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 3px solid rgba(255, 255, 255, 0.2);
    }

    .circle-content {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .circle-value {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
    }

    .circle-label {
        color: white;
        font-size: 0.875rem;
        font-weight: 600;
        margin-top: 0.5rem;
    }

    .circle-description {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.6875rem;
    }

    /* Progress Ring Animation */
    @keyframes progress {
        from { stroke-dashoffset: 283; }
        to { stroke-dashoffset: 70; }
    }

    .progress-ring {
        position: absolute;
        top: -3px;
        left: -3px;
        width: calc(100% + 6px);
        height: calc(100% + 6px);
        transform: rotate(-90deg);
    }

    .progress-ring circle {
        fill: none;
        stroke: rgba(255, 255, 255, 0.9);
        stroke-width: 4;
        stroke-dasharray: 283;
        stroke-dashoffset: 283;
        animation: progress 2s ease-out forwards;
        filter: drop-shadow(0 0 8px rgba(255, 255, 255, 0.5));
    }

    .progress-ring.ring-1 circle { animation-delay: 0.1s; }
    .progress-ring.ring-2 circle { animation-delay: 0.2s; }
    .progress-ring.ring-3 circle { animation-delay: 0.3s; }
    .progress-ring.ring-4 circle { animation-delay: 0.4s; }

    /* AI Features */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .feature-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: block;
    }
    .feature-icon {
        width: 44px;
        height: 44px;
        margin-bottom: 1rem;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    }

    .feature-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        border-color: #667eea;
    }

    .feature-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.375rem;
    }

    .feature-description {
        font-size: 0.75rem;
        color: #64748b;
        line-height: 1.4;
    }

    /* Dashboard Grid */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    /* AI Metrics */
    .metrics-card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 1.5rem;
    }

    .metrics-header {
        margin-bottom: 1.25rem;
    }

    .metrics-header h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.25rem;
    }

    .metrics-header p {
        font-size: 0.75rem;
        color: #64748b;
    }

    .metric-item {
        margin-bottom: 1.25rem;
    }

    .metric-item:last-child {
        margin-bottom: 0;
    }

    .metric-label {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
    }

    .metric-name {
        font-size: 0.8125rem;
        font-weight: 600;
        color: #475569;
    }

    .metric-value {
        font-size: 0.8125rem;
        font-weight: 700;
        color: #0f172a;
    }

    .metric-bar {
        height: 8px;
        background: #f1f5f9;
        border-radius: 4px;
        overflow: hidden;
    }

    .metric-fill {
        height: 100%;
        border-radius: 4px;
        transition: width 1.5s ease;
    }

    /* Activity Feed */
    .activity-card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .activity-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .activity-header h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
    }

    .activity-list {
        padding: 1rem;
        max-height: 280px;
        overflow-y: auto;
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s;
    }

    .activity-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    }

    .activity-content {
        flex: 1;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-item:hover {
        background: #f8fafc;
    }

    .activity-title {
        font-size: 0.8125rem;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 0.25rem;
    }

    .activity-time {
        font-size: 0.6875rem;
        color: #94a3b8;
    }

    /* Recent Products Table */
    .table-card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .table-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
    }

    .table-header h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th {
        background: #f8fafc;
        padding: 0.875rem 1.25rem;
        text-align: left;
        color: #64748b;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
    }

    table td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        font-size: 0.8125rem;
    }

    table tr:hover {
        background: #f8fafc;
    }

    .btn {
        display: inline-block;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .badge {
        padding: 0.25rem 0.625rem;
        border-radius: 5px;
        font-size: 0.6875rem;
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

    @media (max-width: 1200px) {
        .stats-circles {
            grid-template-columns: repeat(2, 1fr);
        }
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
        .features-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<!-- Modern Glassmorphism Stats -->
<div class="stats-container">


    <div class="stats-circles">
        <div class="stat-circle">
            <div class="circle-container">
                <div class="circle-bg"></div>
                <svg class="progress-ring ring-1">
                    <circle cx="55" cy="55" r="45"></circle>
                </svg>
                <div class="circle-content">
                    <div class="circle-value">{{ $stats['total_products'] }}</div>
                </div>
            </div>
            <div class="circle-label">Toplam Ürün</div>
            <div class="circle-description">Katalogda mevcut</div>
        </div>

        <div class="stat-circle">
            <div class="circle-container">
                <div class="circle-bg"></div>
                <svg class="progress-ring ring-2">
                    <circle cx="55" cy="55" r="45"></circle>
                </svg>
                <div class="circle-content">
                    <div class="circle-value">{{ $stats['active_products'] }}</div>
                </div>
            </div>
            <div class="circle-label">Aktif Ürün</div>
            <div class="circle-description">Satışa hazır</div>
        </div>

        <div class="stat-circle">
            <div class="circle-container">
                <div class="circle-bg"></div>
                <svg class="progress-ring ring-3">
                    <circle cx="55" cy="55" r="45"></circle>
                </svg>
                <div class="circle-content">
                    <div class="circle-value">{{ $stats['total_categories'] }}</div>
                </div>
            </div>
            <div class="circle-label">Kategori</div>
            <div class="circle-description">Organize edilmiş</div>
        </div>

        <div class="stat-circle">
            <div class="circle-container">
                <div class="circle-bg"></div>
                <svg class="progress-ring ring-4">
                    <circle cx="55" cy="55" r="45"></circle>
                </svg>
                <div class="circle-content">
                    <div class="circle-value">{{ $stats['total_reviews'] }}</div>
                </div>
            </div>
            <div class="circle-label">Yorum</div>
            <div class="circle-description">AI analiz edildi</div>
        </div>
    </div>
</div>

<!-- AI Features -->
<!-- AI Features -->
<div class="features-grid">
    <a href="{{ route('admin.ai-tools.description') }}" class="feature-card">
        <div class="feature-icon">✨</div>
        <div class="feature-title">Açıklama Üret</div>
        <div class="feature-description">Ürünler için AI destekli açıklama oluştur</div>
    </a>

    <a href="{{ route('admin.ai-tools.sentiment') }}" class="feature-card">
        <div class="feature-icon">💬</div>
        <div class="feature-title">Sentiment Analiz</div>
        <div class="feature-description">Müşteri yorumlarını otomatik analiz et</div>
    </a>

    <a href="{{ route('admin.ai-tools.recommendation') }}" class="feature-card">
        <div class="feature-icon">🎯</div>
        <div class="feature-title">Öneri Sistemi</div>
        <div class="feature-description">Kişiselleştirilmiş ürün önerileri</div>
    </a>

    <a href="{{ route('admin.ai-tools.image-recognition') }}" class="feature-card">
        <div class="feature-icon">📸</div>
        <div class="feature-title">Görsel Tanıma</div>
        <div class="feature-description">Görsellerden otomatik kategori tespit</div>
    </a>
</div>

<!-- Dashboard Grid: Metrics + Activity -->
<div class="dashboard-grid">
    <div class="metrics-card">
        <div class="metrics-header">
            <h3>AI Performans Metrikleri</h3>
            <p>Sistem başarı oranları</p>
        </div>

        <div class="metric-item">
            <div class="metric-label">
                <span class="metric-name">Açıklama Üretimi</span>
                <span class="metric-value">94%</span>
            </div>
            <div class="metric-bar">
                <div class="metric-fill" style="width:94%; background:linear-gradient(90deg, #667eea, #764ba2);"></div>
            </div>
        </div>

        <div class="metric-item">
            <div class="metric-label">
                <span class="metric-name">Sentiment Analizi</span>
                <span class="metric-value">96%</span>
            </div>
            <div class="metric-bar">
                <div class="metric-fill" style="width:96%; background:linear-gradient(90deg, #667eea, #764ba2);"></div>
            </div>
        </div>

        <div class="metric-item">
            <div class="metric-label">
                <span class="metric-name">Görsel Tanıma</span>
                <span class="metric-value">90%</span>
            </div>
            <div class="metric-bar">
                <div class="metric-fill" style="width:90%; background:linear-gradient(90deg, #667eea, #764ba2);"></div>
            </div>
        </div>

        <div class="metric-item">
            <div class="metric-label">
                <span class="metric-name">Genel Başarı</span>
                <span class="metric-value">98%</span>
            </div>
            <div class="metric-bar">
                <div class="metric-fill" style="width:98%; background:linear-gradient(90deg, #10b981, #059669);"></div>
            </div>
        </div>
    </div>

    <div class="activity-card">
        <div class="activity-header">
            <h3>Son Aktiviteler</h3>
        </div>
        <div class="activity-list">
            <div class="activity-item">
                <div class="activity-icon">✨</div>
                <div class="activity-content">
                    <div class="activity-title">AI açıklama üretildi</div>
                    <div class="activity-time">2 dakika önce</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon">📦</div>
                <div class="activity-content">
                    <div class="activity-title">Yeni ürün eklendi</div>
                    <div class="activity-time">15 dakika önce</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon">📸</div>
                <div class="activity-content">
                    <div class="activity-title">Görsel tanıma yapıldı</div>
                    <div class="activity-time">1 saat önce</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon">💬</div>
                <div class="activity-content">
                    <div class="activity-title">Sentiment analizi tamamlandı</div>
                    <div class="activity-time">2 saat önce</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon">📁</div>
                <div class="activity-content">
                    <div class="activity-title">Kategori güncellendi</div>
                    <div class="activity-time">3 saat önce</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon">🎯</div>
                <div class="activity-content">
                    <div class="activity-title">Yeni öneri oluşturuldu</div>
                    <div class="activity-time">4 saat önce</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Products Table -->
<div class="table-card">
    <div class="table-header">
        <h3>Son Eklenen Ürünler</h3>
        <span class="badge badge-info">{{ $recent_products->count() }} ürün</span>
    </div>

    @if($recent_products->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ürün Adı</th>
                    <th>Kategori</th>
                    <th>Fiyat</th>
                    <th>Stok</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recent_products as $product)
                <tr>
                    <td><strong>#{{ $product->id }}</strong></td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td><strong>{{ number_format($product->price, 2) }} ₺</strong></td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        @if($product->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Pasif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn">Düzenle</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection