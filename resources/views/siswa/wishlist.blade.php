<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PerpusDigital - Solusi Literasi Modern</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .hero {
            padding: 100px 0;
        }

        .feature-icon {
            font-size: 2rem;
            color: #2563eb;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold">📚 PerpusDigital</a>

        <div>
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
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
    <div class="container">
        <h1 class="display-4 fw-bold">Pinjam Buku Jadi Lebih Mudah</h1>
        <p class="lead text-muted">
            Akses ribuan koleksi buku digital kapan saja dan di mana saja.
        </p>

        <div class="mt-4">
            @guest
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5">Mulai Sekarang</a>
            @else
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('siswa.dashboard') }}"
                   class="btn btn-primary btn-lg px-5">
                    Masuk Dashboard
                </a>
            @endguest
        </div>
    </div>
</header>

<section class="container py-5">
    <div class="row text-center">
        <div class="col-md-4">
            <div class="feature-icon mb-2">⚡</div>
            <h4>Proses Cepat</h4>
            <p>Pinjam buku hanya dalam hitungan detik.</p>
        </div>

        <div class="col-md-4">
            <div class="feature-icon mb-2">⚖️</div>
            <h4>Denda Otomatis</h4>
            <p>Perhitungan denda transparan & akurat.</p>
        </div>

        <div class="col-md-4">
            <div class="feature-icon mb-2">📊</div>
            <h4>Laporan Digital</h4>
            <p>Export data langsung ke Excel.</p>
        </div>
    </div>
</section>

<footer class="text-center py-4 border-top">
    <p class="text-muted mb-0">
        &copy; 2026 PerpusDigital
    </p>
</footer>

</body>
</html>