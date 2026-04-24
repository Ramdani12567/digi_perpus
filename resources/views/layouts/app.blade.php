{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>DEPPRIDE | PerpusDigital</title>

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        body {
            background: #f1f5f9;
            font-family: 'Inter', sans-serif;
            color: #0f172a;
        }
        /* ===== SIDEBAR ===== */
        .sidebar {
            min-height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
        }
        .sidebar h5 {
            font-weight: 600;
        }
        .sidebar .nav-link {
            color: #64748b;
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 6px;
            transition: all 0.2s ease;
        }
        .sidebar .nav-link:hover {
            background: #f1f5f9;
            color: #2563eb;
            transform: translateX(3px);
        }
        .sidebar .nav-link.active {
            background: #2563eb;
            color: white;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        /* ===== CARD ===== */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        }
        /* ===== BUTTON ===== */
        .btn {
            border-radius: 10px;
        }
        .btn-primary {
            background: #2563eb;
            border: none;
        }
        .btn-primary:hover {
            background: #1d4ed8;
        }
        /* ===== TABLE ===== */
        .table {
            border-radius: 12px;
            overflow: hidden;
        }
        .table thead {
            background: #f8fafc;
        }
        .table tbody tr:hover {
            background: #f1f5f9;
        }
        /* ===== BADGE ===== */
        .badge {
            border-radius: 8px;
            padding: 6px 10px;
        }
        /* ===== SCROLL ===== */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5f5;
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            @auth
            <!-- SIDEBAR -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky px-3 py-3">

                    <h5 class="text-center mb-4">
                        📚 DEPPRIDE
                        <div style="font-size:11px; color:#64748b;">
                            Digital Library
                        </div>
                    </h5>

                    <ul class="nav flex-column">
                        {{-- Dashboard --}}
                        <li>
                            <a class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}"
                                href="{{ route('siswa.dashboard') }}">
                                <i class="fas fa-home me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        {{-- Jelajah Buku --}}
                        <li>
                            <a class="nav-link {{ request()->routeIs('siswa.buku.*') ? 'active' : '' }}"
                                href="{{ route('siswa.buku.index') }}">
                                <i class="fas fa-book me-2"></i>
                                Jelajah Buku
                            </a>
                        </li>
                        {{-- Riwayat --}}
                        <li>
                            <a class="nav-link {{ request()->routeIs('siswa.riwayat') ? 'active' : '' }}"
                                href="{{ route('siswa.riwayat') }}">
                                <i class="fas fa-history me-2"></i>
                                Riwayat
                            </a>
                        </li>
                        {{-- Wishlist --}}
                        <li>
                            <a class="nav-link {{ request()->routeIs('siswa.wishlist.*') ? 'active' : '' }}"
                                href="{{ route('siswa.wishlist.index') }}">
                                <i class="fas fa-heart me-2"></i>
                                Wishlist
                            </a>
                        </li>
                        {{-- Profile --}}
                        <li>
                            <a class="nav-link {{ request()->routeIs('siswa.profile') ? 'active' : '' }}"
                                href="{{ route('siswa.profile') }}">
                                <i class="fas fa-user me-2"></i>
                                Profil
                            </a>
                        </li>
                    </ul>

                    <hr>

                    {{-- Logout dengan Form POST --}}
                    <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar?')">
                        @csrf
                        <button type="submit" style="width:100%; border:none; background:none; cursor:pointer; padding:0; font:inherit;">
                            <span class="nav-icon"><i class="fas fa-arrow-right-from-bracket"></i></span>
                            Keluar
                        </button>
                    </form>

                </div>
            </nav>
            @endauth

            <!-- MAIN -->
            <main class="{{ Auth::check() ? 'col-md-9 ms-sm-auto col-lg-10' : 'col-12' }} px-md-4 py-4">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- SCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>