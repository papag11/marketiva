<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'Marketiva') }} — Marketplace Modern Indonesia</title>

  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800,900" rel="stylesheet" />

  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @else
    <style>
      *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
      html { font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; -webkit-text-size-adjust: 100%; }
      body { background: #fafafa; color: #16213e; min-height: 100vh; }
      a { color: inherit; text-decoration: none; }
      img { display: block; max-width: 100%; height: auto; }

      :root {
        --pink: #e63e6d;
        --navy: #16213e;
        --pink-light: #fff0f5;
        --pink-border: rgba(230,62,109,0.15);
      }

      .welcome-body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        background: linear-gradient(135deg, #fff0f5 0%, #fafcff 50%, #f0f4ff 100%);
        position: relative;
        overflow: hidden;
      }

      /* Background decoration */
      .bg-blob-1 {
        position: fixed;
        top: -200px; right: -200px;
        width: 600px; height: 600px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(230,62,109,0.08) 0%, transparent 70%);
        pointer-events: none;
        z-index: 0;
      }
      .bg-blob-2 {
        position: fixed;
        bottom: -200px; left: -200px;
        width: 500px; height: 500px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(22,33,62,0.06) 0%, transparent 70%);
        pointer-events: none;
        z-index: 0;
      }

      .welcome-nav {
        position: relative;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 2rem;
        background: rgba(255,255,255,0.80);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(230,62,109,0.08);
      }

      .logo-mark {
        display: flex;
        align-items: center;
        gap: 0.625rem;
      }
      .logo-icon {
        width: 40px; height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, #e63e6d 0%, #c4325a 100%);
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 4px 12px rgba(230,62,109,0.3);
        color: white;
        font-weight: 900;
        font-size: 0.9rem;
        letter-spacing: -0.5px;
      }
      .logo-text {
        font-size: 1.25rem;
        font-weight: 900;
        color: var(--navy);
        letter-spacing: -0.5px;
      }
      .logo-text span { color: var(--pink); }

      .nav-links {
        display: flex;
        align-items: center;
        gap: 0.75rem;
      }
      .nav-btn-ghost {
        padding: 0.5rem 1.125rem;
        border-radius: 99px;
        border: 1px solid rgba(22,33,62,0.15);
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--navy);
        transition: all .18s ease;
        background: transparent;
      }
      .nav-btn-ghost:hover {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
      }
      .nav-btn-primary {
        padding: 0.5rem 1.25rem;
        border-radius: 99px;
        background: var(--pink);
        color: white;
        font-size: 0.875rem;
        font-weight: 700;
        box-shadow: 0 4px 14px rgba(230,62,109,0.3);
        transition: all .18s ease;
        border: none;
      }
      .nav-btn-primary:hover {
        background: #d83261;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(230,62,109,0.35);
      }

      .hero {
        position: relative;
        z-index: 1;
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 5rem 1.5rem 4rem;
        text-align: center;
      }

      .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 1rem;
        border-radius: 99px;
        background: rgba(230,62,109,0.08);
        border: 1px solid rgba(230,62,109,0.2);
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--pink);
        letter-spacing: 0.05em;
        text-transform: uppercase;
        margin-bottom: 1.5rem;
        animation: fadeUp 0.6s ease both;
      }

      .hero-title {
        font-size: clamp(2.5rem, 7vw, 4.5rem);
        font-weight: 900;
        line-height: 1.1;
        color: var(--navy);
        letter-spacing: -0.03em;
        max-width: 800px;
        animation: fadeUp 0.7s ease 0.1s both;
      }
      .hero-title .highlight {
        color: var(--pink);
        position: relative;
        display: inline-block;
      }
      .hero-title .highlight::after {
        content: '';
        position: absolute;
        bottom: 4px; left: 0; right: 0;
        height: 3px;
        background: var(--pink);
        border-radius: 2px;
        opacity: 0.3;
      }

      .hero-sub {
        margin-top: 1.5rem;
        font-size: 1.125rem;
        color: #64748b;
        max-width: 520px;
        line-height: 1.65;
        animation: fadeUp 0.7s ease 0.2s both;
      }

      .hero-actions {
        margin-top: 2.5rem;
        display: flex;
        flex-wrap: wrap;
        gap: 0.875rem;
        justify-content: center;
        animation: fadeUp 0.7s ease 0.3s both;
      }

      .btn-hero-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.875rem 2rem;
        border-radius: 99px;
        background: var(--pink);
        color: white;
        font-size: 1rem;
        font-weight: 800;
        box-shadow: 0 10px 28px rgba(230,62,109,0.35);
        transition: all .2s ease;
        border: none;
      }
      .btn-hero-primary:hover {
        background: #d83261;
        transform: translateY(-2px);
        box-shadow: 0 14px 32px rgba(230,62,109,0.40);
      }
      .btn-hero-secondary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.875rem 2rem;
        border-radius: 99px;
        border: 2px solid var(--navy);
        color: var(--navy);
        font-size: 1rem;
        font-weight: 700;
        background: transparent;
        transition: all .2s ease;
      }
      .btn-hero-secondary:hover {
        background: var(--navy);
        color: white;
        transform: translateY(-2px);
      }

      .hero-stats {
        margin-top: 3.5rem;
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        justify-content: center;
        animation: fadeUp 0.7s ease 0.4s both;
      }
      .stat-pill {
        padding: 0.75rem 1.5rem;
        border-radius: 20px;
        background: white;
        border: 1px solid rgba(230,62,109,0.12);
        box-shadow: 0 8px 20px rgba(15,23,42,0.06);
        display: flex;
        flex-direction: column;
        align-items: center;
        min-width: 120px;
      }
      .stat-pill .value {
        font-size: 1.5rem;
        font-weight: 900;
        color: var(--navy);
        line-height: 1;
      }
      .stat-pill .value span { color: var(--pink); }
      .stat-pill .label {
        font-size: 0.75rem;
        color: #94a3b8;
        margin-top: 0.25rem;
        font-weight: 600;
      }

      .features {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1rem;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 1.5rem 5rem;
        animation: fadeUp 0.8s ease 0.5s both;
      }
      .feature-card {
        background: white;
        border: 1px solid rgba(230,62,109,0.1);
        border-radius: 24px;
        padding: 1.5rem;
        box-shadow: 0 8px 20px rgba(15,23,42,0.05);
        transition: transform .2s ease, box-shadow .2s ease;
      }
      .feature-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 32px rgba(15,23,42,0.1);
      }
      .feature-icon {
        width: 48px; height: 48px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.5rem;
      }
      .feature-title {
        font-size: 1rem;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 0.375rem;
      }
      .feature-desc {
        font-size: 0.875rem;
        color: #64748b;
        line-height: 1.6;
      }

      .footer-bar {
        position: relative;
        z-index: 1;
        text-align: center;
        padding: 1.5rem;
        border-top: 1px solid rgba(230,62,109,0.08);
        background: rgba(255,255,255,0.6);
        backdrop-filter: blur(8px);
        font-size: 0.8125rem;
        color: #94a3b8;
      }
      .footer-bar a { color: var(--pink); font-weight: 600; }

      @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
      }

      @media (max-width: 640px) {
        .welcome-nav { padding: 1rem; }
        .nav-links .nav-btn-ghost { display: none; }
        .hero { padding: 3rem 1rem 2rem; }
        .hero-sub { font-size: 1rem; }
        .features { grid-template-columns: 1fr; }
      }
    </style>
  @endif
</head>
<body>
  <div class="welcome-body">
    <div class="bg-blob-1"></div>
    <div class="bg-blob-2"></div>

    {{-- Navbar --}}
    <nav class="welcome-nav">
      <a href="{{ route('home') }}" class="logo-mark">
        <div class="logo-icon">ma</div>
        <div class="logo-text">Market<span>iva</span></div>
      </a>

      @if (Route::has('login'))
        <div class="nav-links">
          @auth
            <a href="{{ url('/dashboard') }}" class="nav-btn-ghost">Dashboard</a>
          @else
            <a href="{{ route('login') }}" class="nav-btn-ghost">Masuk</a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="nav-btn-primary">Daftar Gratis</a>
            @endif
          @endauth
        </div>
      @endif
    </nav>

    {{-- Hero --}}
    <section class="hero">
      <div class="hero-badge">
        <span>✨</span>
        Marketplace Modern Indonesia
      </div>

      <h1 class="hero-title">
        Belanja & Jual di<br>
        <span class="highlight">Marketiva</span>
      </h1>

      <p class="hero-sub">
        Platform marketplace terpercaya dengan fitur live shopping, pembayaran aman, dan pengiriman ke seluruh Indonesia.
      </p>

      <div class="hero-actions">
        <a href="{{ route('home') }}" class="btn-hero-primary">
          🛒 Mulai Belanja
        </a>
        @guest
          @if (Route::has('register'))
            <a href="{{ route('register') }}" class="btn-hero-secondary">
              Buka Toko Gratis →
            </a>
          @endif
        @endguest
        @auth
          <a href="{{ url('/dashboard') }}" class="btn-hero-secondary">
            Dashboard →
          </a>
        @endauth
      </div>

      <div class="hero-stats">
        <div class="stat-pill">
          <div class="value">10<span>K+</span></div>
          <div class="label">Produk Aktif</div>
        </div>
        <div class="stat-pill">
          <div class="value">5<span>K+</span></div>
          <div class="label">Penjual</div>
        </div>
        <div class="stat-pill">
          <div class="value">50<span>K+</span></div>
          <div class="label">Pembeli</div>
        </div>
        <div class="stat-pill">
          <div class="value">4.9<span>★</span></div>
          <div class="label">Rating</div>
        </div>
      </div>
    </section>

    {{-- Feature Cards --}}
    <div class="features">
      <div class="feature-card">
        <div class="feature-icon" style="background: #fff0f5;">📺</div>
        <div class="feature-title">Live Shopping</div>
        <div class="feature-desc">Saksikan demo produk langsung dari seller dan beli saat siaran berlangsung.</div>
      </div>
      <div class="feature-card">
        <div class="feature-icon" style="background: #f0f4ff;">🛡️</div>
        <div class="feature-title">Pembayaran Aman</div>
        <div class="feature-desc">Dana disimpan hingga barang diterima. Dilindungi sistem escrow otomatis.</div>
      </div>
      <div class="feature-card">
        <div class="feature-icon" style="background: #f0fff4;">⚡</div>
        <div class="feature-title">Flash Sale</div>
        <div class="feature-desc">Harga spesial terbatas waktu. Jangan sampai ketinggalan penawaran terbaik.</div>
      </div>
      <div class="feature-card">
        <div class="feature-icon" style="background: #fffbf0;">🚚</div>
        <div class="feature-title">Pengiriman Cepat</div>
        <div class="feature-desc">Terintegrasi dengan berbagai jasa pengiriman terpercaya di seluruh Indonesia.</div>
      </div>
    </div>

    {{-- Footer --}}
    <footer class="footer-bar">
      © {{ date('Y') }} <a href="{{ route('home') }}">Marketiva</a> — Marketplace Modern Indonesia.
      Dibangun dengan Laravel & ❤️
    </footer>
  </div>
</body>
</html>