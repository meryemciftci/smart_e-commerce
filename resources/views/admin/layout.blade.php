<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - AI E-Commerce</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            line-height: 1.6;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background:  linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 2rem 0;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.12);
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #1e293b;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 3px;
        }

        .logo {
            padding: 0 2rem 2rem 2rem;
            border-bottom: 1px solid #1e293b;
            margin-bottom: 2rem;
        }

        .logo h2 {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo span {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            padding: 0.5rem;
            border-radius: 10px;
            font-size: 1.25rem;
        }

        .nav-section {
            padding: 0 1rem;
            margin-bottom: 2rem;
        }

        .nav-title {
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0 1rem;
            margin-bottom: 0.75rem;
        }

        .nav-links {
            list-style: none;
        }

        .nav-links a {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 1rem;
    color: #cbd5e1;
    text-decoration: none;
    border-radius: 8px;
    margin-bottom: 0.25rem;
    transition: all 0.2s ease;
    font-size: 0.95rem;
    font-weight: 500;
}

.nav-links a:hover {
    background: rgba(255, 255, 255, 0.08);
    color: #fff;
    transform: translateX(4px);
}

.nav-links a.active {
    background: rgba(255, 255, 255, 0.14);
    color: #fff;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
}



        .nav-links a .icon {
            font-size: 1.25rem;
            width: 24px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
        }

        /* Top Bar */
        .top-bar {
            background: #fff;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
        }

        .page-title h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #0f172a;
        }

        .page-title p {
            color: #64748b;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        .top-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 1rem;
            background: #f8fafc;
            border-radius: 8px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
        }

        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: #0f172a;
        }

        /* Content Area */
        .content-area {
            padding: 2rem;
        }

        /* Alert Messages */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideDown 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border-left: 4px solid #22c55e;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }
        }

        /* Additional Utilities */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-primary {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }
        @keyframes pulse-ai {
            0%, 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
            50% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">


        <nav>
            <div class="nav-section">
                <div class="nav-title">Ana Menü</div>
                <ul class="nav-links">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <span class="icon">📊</span>
                            <span>AnaSayfa</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                            <span class="icon">📦</span>
                            <span>Ürünler</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            <span class="icon">📁</span>
                            <span>Kategoriler</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="nav-section">
    <div class="nav-title">AI Araçları</div>
    <ul class="nav-links">
        <li>
            <a href="{{ route('admin.ai-tools.description') }}" class="{{ request()->routeIs('admin.ai-tools.description') ? 'active' : '' }}">
                <span class="icon">✨</span>
                <span>Açıklama Üret</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.ai-tools.sentiment') }}" class="{{ request()->routeIs('admin.ai-tools.sentiment') ? 'active' : '' }}">
                <span class="icon">💬</span>
                <span>Yorum Analizi</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.ai-tools.recommendation') }}" class="{{ request()->routeIs('admin.ai-tools.recommendation') ? 'active' : '' }}">
                <span class="icon">🎯</span>
                <span>Öneri Sistemi</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.ai-tools.image-recognition') }}" class="{{ request()->routeIs('admin.ai-tools.image-recognition') ? 'active' : '' }}">
                <span class="icon">📸</span>
                <span>Görsel Tanıma</span>
            </a>
        </li>
    </ul>
</div>

            <div class="nav-section">
                <div class="nav-title">Sistem</div>
                <ul class="nav-links">
                    <li>
                        <a href="#">
                            <span class="icon">⚙️</span>
                            <span>Ayarlar</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="icon">📖</span>
                            <span>Dokümantasyon</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
    <div class="page-title">
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
            <h1>@yield('page-title', 'Dashboard')</h1>
            @if(request()->routeIs('admin.dashboard'))
            <span style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.375rem 0.875rem; background: linear-gradient(135deg, #dcfce7 0%, #d1fae5 100%); border-radius: 20px; font-size: 0.75rem; font-weight: 700; color: #065f46; border: 2px solid #10b981; animation: pulse-ai 3s ease-in-out infinite;">
                <span>🤖</span>
                <span>AI Sistemleri Aktif</span>
            </span>
            @endif
        </div>
        <p>@yield('page-subtitle', '')</p>
    </div>

    <div class="top-actions">
        <div class="user-info">
            <div class="user-avatar">A</div>
            <span class="user-name">Admin</span>
        </div>
    </div>
</div>

        <!-- Content -->
        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success">
                    <span style="font-size: 1.25rem;">✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    <span style="font-size: 1.25rem;">❌</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>