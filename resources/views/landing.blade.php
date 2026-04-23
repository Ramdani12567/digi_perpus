<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PerpusDigital - Solusi Literasi Modern</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4f7fff;
            --primary-dark: #3b6fff;
            --secondary: #8b5cf6;
            --text-dark: #111827;
            --text-muted: #6b7280;
            --bg-light: #f4f7fc;
            --card-border: rgba(0,0,0,0.05);
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--bg-light);
            font-family: 'Segoe UI', sans-serif;
            color: var(--text-dark);
        }

        a {
            text-decoration: none;
        }

        /* Navbar */
        .navbar {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .navbar-brand {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text-dark);
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            border-radius: 12px;
            padding: 10px 22px;
            font-weight: 600;
            box-shadow: 0 8px 24px rgba(79,127,255,0.18);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-outline-primary {
            border: 1px solid var(--primary);
            color: var(--primary);
            border-radius: 12px;
            padding: 10px 22px;
            font-weight: 600;
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
        }

        /* Hero */
        .hero {
            padding: 120px 0 90px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(79,127,255,0.08);
            border-radius: 50%;
            top: -200px;
            right: -150px;
            z-index: 0;
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(139,92,246,0.06);
            border-radius: 50%;
            bottom: -180px;
            left: -100px;
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(79,127,255,0.08);
            color: var(--primary);
            font-weight: 600;
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 1.1rem;
            color: var(--text-muted);
            max-width: 700px;
            margin: 0 auto;
        }

        /* Stats */
        .stats {
            margin-top: 50px;
        }

        .stat-box {
            background: white;
            border-radius: 18px;
            padding: 28px;
            border: 1px solid var(--card-border);
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 14px;
            margin-top: 6px;
        }

        /* Features */
        .section-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .section-subtitle {
            color: var(--text-muted);
            margin-bottom: 50px;
        }

        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 32px 28px;
            border: 1px solid var(--card-border);
            box-shadow: 0 8px 24px rgba(0,0,0,0.03);
            height: 100%;
            transition: 0.2s;
        }

        .feature-card:hover {
            transform: translateY(-4px);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: rgba(79,127,255,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 18px;
        }

        .feature-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .feature-desc {
            color: var(--text-muted);
            font-size: 15px;
        }

        /* Footer */
        footer {
            margin-top: 80px;
            background: white;
            border-top: 1px solid rgba(0,0,0,0.05);
        }

        footer p {
            color: var(--text-muted);
            font-size: 14px;
        }

        @media(max-width: 768px) {
            .hero h1 {
                font-size: 2.2rem;
            }

            .hero {
                padding: 90px 0 70px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg py-3">
    <div class="container">
        <a class="navbar-brand">
            📚 PerpusDigital
        </a>

        <div>
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">
                    Login
                </a>

                <a href="{{ route('register') }}" class="btn btn-primary">
                    Daftar
                </a>
            @else
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('siswa.dashboard') }}"
                   class="btn btn-primary">
                    Dashboard
                </a>
            @endguest
        </div>
    </div>
</nav>

<header class="hero text-center">
    <div class="container hero-content">

        <div class="hero-badge">
            Sistem Perpustakaan Digital Modern
        </div>

        <h1>
            Pinjam Buku Jadi <br>
            Lebih Cepat & Lebih Mudah
        </h1>

        <p>
            Kelola peminjaman buku, approval admin, pengembalian,
            denda otomatis, hingga laporan digital dalam satu sistem.
        </p>

        <div class="mt-4">
            @guest
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5">
                    Mulai Sekarang
                </a>
            @else
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('siswa.dashboard') }}"
                   class="btn btn-primary btn-lg px-5">
                    Masuk Dashboard
                </a>
            @endguest
        </div>

        <div class="row stats g-4 justify-content-center">
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Koleksi Buku</div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Siswa Aktif</div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Akses Digital</div>
                </div>
            </div>
        </div>

    </div>
</header>

<section class="container py-5 text-center">
    <h2 class="section-title">
        Kenapa Memilih PerpusDigital?
    </h2>

    <p class="section-subtitle">
        Sistem modern untuk mengelola seluruh aktivitas perpustakaan sekolah
    </p>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <div class="feature-title">Proses Super Cepat</div>
                <div class="feature-desc">
                    Peminjaman dan approval buku hanya dalam hitungan detik.
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">⚖️</div>
                <div class="feature-title">Denda Otomatis</div>
                <div class="feature-desc">
                    Sistem menghitung keterlambatan dan kerusakan buku secara otomatis.
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <div class="feature-title">Laporan Digital</div>
                <div class="feature-desc">
                    Export data peminjaman dan pengembalian langsung ke Excel.
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="text-center py-4">
    <p class="mb-0">
        &copy; 2026 PerpusDigital — Sistem Informasi Perpustakaan Modern
    </p>
</footer>

</body>
</html>