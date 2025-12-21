<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI E-Commerce - Yapay Zeka Destekli Alışveriş</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #ffffff;
            color: #2c3e50;
            line-height: 1.6;
        }

        /* Header */
        .header {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a1a1a;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            color: #6b7280;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: #1a1a1a;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #1a1a1a;
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            max-width: 1200px;
            margin: 0 auto;
            padding: 5rem 2rem;
            text-align: center;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            letter-spacing: -2px;
        }

        .hero p {
            font-size: 1.25rem;
            color: #6b7280;
            max-width: 600px;
            margin: 0 auto 2.5rem;
            font-weight: 400;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .btn {
            padding: 1rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-primary {
            background: #1a1a1a;
            color: #fff;
        }

        .btn-primary:hover {
            background: #000;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #1a1a1a;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        /* Features */
        .features {
            background: #f9fafb;
            padding: 5rem 2rem;
        }

        .features-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 3rem;
            letter-spacing: -1px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: #fff;
            padding: 2.5rem;
            border-radius: 16px;
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            border-color: #1a1a1a;
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .feature-card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 0.75rem;
        }

        .feature-card p {
            color: #6b7280;
            line-height: 1.7;
            font-size: 0.95rem;
        }

        /* Products */
        .products {
            max-width: 1200px;
            margin: 0 auto;
            padding: 5rem 2rem;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .product-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid #f3f4f6;
            text-decoration: none;
            display: block;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border-color: #e5e7eb;
        }

        .product-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #9ca3af;
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-category {
            font-size: 0.75rem;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .product-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 0.75rem;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1a1a1a;
        }

        /* Stats */
        .stats {
            background: #1a1a1a;
            color: #fff;
            padding: 4rem 2rem;
        }

        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -2px;
        }

        .stat-label {
            color: #9ca3af;
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* Footer */
        .footer {
            background: #f9fafb;
            padding: 3rem 2rem;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer p {
            color: #6b7280;
            font-size: 0.95rem;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .nav-links {
                display: none;
            }

            .features-grid,
            .products-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="nav-container">
            <a href="{{ route('home') }}" class="logo">AI Commerce</a>
            <nav>
                <ul class="nav-links">
                    <li><a href="{{ route('home') }}">Ana Sayfa</a></li>
                    <li><a href="{{ route('products') }}">Ürünler</a></li>
                    <li><a href="{{ route('ai-features') }}">AI Özellikleri</a></li>
                    <li><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Yapay Zeka ile<br>Alışveriş Deneyimi</h1>
        <p>Ürün önerileri, otomatik açıklamalar ve görsel tanıma ile desteklenen yeni nesil e-ticaret platformu</p>
        <div class="hero-buttons">
            <a href="{{ route('products') }}" class="btn btn-primary">Ürünleri İncele</a>
            <a href="{{ route('ai-features') }}" class="btn btn-secondary">AI Özellikleri</a>
        </div>
    </section>

    <!-- Features -->
    <section class="features">
        <div class="features-container">
            <h2 class="section-title">Yapay Zeka Destekli Özellikler</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">✨</div>
                    <h3>Akıllı Açıklamalar</h3>
                    <p>AI, ürünleriniz için SEO uyumlu ve satış odaklı açıklamalar otomatik oluşturur</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3>Kişisel Öneriler</h3>
                    <p>Kullanıcı davranışlarına göre kişiselleştirilmiş ürün önerileri sunar</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📸</div>
                    <h3>Görsel Tanıma</h3>
                    <p>Ürün görsellerinden otomatik kategori ve özellik tespiti yapar</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">💬</div>
                    <h3>Yorum Analizi</h3>
                    <p>Müşteri yorumlarını analiz ederek pozitif/negatif değerlendirmeler yapar</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products -->
    <section class="products">
        <h2 class="section-title">Öne Çıkan Ürünler</h2>
        <div class="products-grid">
            @foreach($featured_products as $product)
            <a href="{{ route('product.detail', $product->id) }}" class="product-card">
                <div class="product-image">
                    📦
                </div>
                <div class="product-info">
                    <div class="product-category">{{ $product->category->name ?? 'Genel' }}</div>
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-price">{{ number_format($product->price, 2) }} ₺</div>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <!-- Stats -->
    <section class="stats">
        <div class="stats-container">
            <div class="stat-item">
                <div class="stat-number">{{ $featured_products->count() }}+</div>
                <div class="stat-label">Ürün</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $categories->count() }}</div>
                <div class="stat-label">Kategori</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100%</div>
                <div class="stat-label">AI Destekli</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Hizmet</div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2025 AI Commerce. Tüm hakları saklıdır.</p>
        </div>
    </footer>
</body>
</html>
