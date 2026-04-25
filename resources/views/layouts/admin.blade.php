<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #0f1117;
            --sidebar-border: rgba(255, 255, 255, 0.06);
            --accent: #4f7fff;
            --accent-glow: rgba(79, 127, 255, 0.25);
            --accent-soft: rgba(79, 127, 255, 0.12);
            --text-muted: #6b7280;
            --surface: #ffffff;
            --body-bg: #f4f6fb;
            --card-border: rgba(0, 0, 0, 0.07);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--body-bg);
            margin: 0;
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
            border-right: 1px solid var(--sidebar-border);
        }

        .sidebar-brand {
            padding: 28px 24px 22px;
            border-bottom: 1px solid var(--sidebar-border);
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--accent), #7c6fff);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            box-shadow: 0 4px 16px var(--accent-glow);
        }

        .brand-icon i {
            color: #fff;
            font-size: 16px;
        }

        .brand-title {
            font-family: 'DM Serif Display', serif;
            font-size: 20px;
            color: #fff;
            letter-spacing: 0.01em;
            line-height: 1.2;
        }

        .brand-sub {
            font-size: 10px;
            color: #4b5563;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            margin-top: 3px;
            font-weight: 600;
        }

        /* Nav */
        .sidebar-nav {
            flex: 1;
            padding: 20px 16px;
            overflow-y: auto;
        }

        .nav-label {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.14em;
            color: #374151;
            text-transform: uppercase;
            padding: 0 10px;
            margin: 20px 0 8px;
        }

        .nav-label:first-child {
            margin-top: 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            color: #6b7280;
            text-decoration: none;
            transition: all 0.18s ease;
            position: relative;
            margin-bottom: 2px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #e5e7eb;
        }

        .nav-link.active {
            background: var(--accent-soft);
            color: #93b4ff;
            font-weight: 600;
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: var(--accent);
            border-radius: 0 3px 3px 0;
            box-shadow: 0 0 8px var(--accent-glow);
        }

        .nav-link .nav-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            background: rgba(255, 255, 255, 0.04);
            flex-shrink: 0;
            transition: background 0.18s;
        }

        .nav-link.active .nav-icon {
            background: rgba(79, 127, 255, 0.2);
        }

        .nav-link:hover .nav-icon {
            background: rgba(255, 255, 255, 0.08);
        }

        /* Sidebar footer */
        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--sidebar-border);
            background: rgba(0, 0, 0, 0.2);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.04);
            margin-bottom: 8px;
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), #7c6fff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .user-name {
            font-size: 13px;
            font-weight: 600;
            color: #e5e7eb;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: 10.5px;
            color: #4b5563;
            font-weight: 500;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            color: #f87171;
            text-decoration: none;
            transition: all 0.18s;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
        }

        .logout-btn .nav-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(239, 68, 68, 0.08);
        }

        /* ── Main area ── */
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--card-border);
            padding: 0 28px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .page-title {
            font-size: 18px;
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.02em;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .date-badge {
            font-size: 12px;
            color: var(--text-muted);
            background: #f3f4f6;
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 500;
            border: 1px solid #e5e7eb;
        }

        /* Content */
        .content-area {
            flex: 1;
            padding: 28px;
        }

        /* Alerts */
        .alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 500;
            border: 1px solid transparent;
            transition: opacity 0.5s ease;
        }

        .alert-success {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        .alert-success .alert-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #dcfce7;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #16a34a;
            flex-shrink: 0;
        }

        .alert-error {
            background: #fff1f2;
            border-color: #fecdd3;
            color: #9f1239;
        }

        .alert-error .alert-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #ffe4e6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e11d48;
            flex-shrink: 0;
        }

        /* Page fade-in */
        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-content {
            animation: fadeSlideIn 0.35s ease both;
        }

        /* Scrollbar */
        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: #374151;
            border-radius: 4px;
        }
    </style>
</head>

<body>

    {{-- DEMO ONLY: remove below block in production --}}
    <style>
        /* Demo mode helpers */
        .demo-body {
            background: var(--body-bg);
            min-height: 100vh;
        }
    </style>

    <aside class="sidebar">
        <!-- Brand -->
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="brand-title">Perpustakaan</div>
            <div class="brand-sub">Panel Management</div>
        </div>

        <!-- Navigation -->
        <nav class="sidebar-nav">
            <div class="nav-label">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}"
                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-chart-pie"></i></span>
                Dashboard
            </a>

            <a href="{{ route('admin.books.index') }}"
                class="nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-book"></i></span>
                Kelola Buku
            </a>

            <a href="{{ route('admin.members.index') }}"
                class="nav-link {{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-users"></i></span>
                Kelola Anggota
            </a>

            <a href="{{ route('admin.transaksi.index') }}"
                class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-arrow-right-arrow-left"></i></span>
                Transaksi
            </a>
        </nav>

        <!-- Footer -->
        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>

                <div>
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Administrator</div>
                </div>
            </div>

            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="button" id="btn-logout" class="logout-btn"
                    style="width:100%; border:none; background:none; cursor:pointer;">
                    <span class="nav-icon">
                        <i class="fas fa-arrow-right-from-bracket"></i>
                    </span>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <!-- Topbar -->
        <header class="topbar">
            <h1 class="page-title">@yield('title')</h1>
            <div class="topbar-right">
                <span class="date-badge">
                    <i class="far fa-calendar-alt" style="margin-right:6px; opacity:.6;"></i>
                    {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
                </span>
            </div>
        </header>

        <!-- Main Content -->
        <main class="content-area">
            @if(session('success'))
            <div class="alert alert-success alert-auto-hide">
                <div class="alert-icon"><i class="fas fa-check"></i></div>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-error alert-auto-hide">
                <div class="alert-icon"><i class="fas fa-xmark"></i></div>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            <div class="page-content">
                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('btn-logout').addEventListener('click', function() {

            Swal.fire({
                title: 'Logout dari Admin Panel?',
                text: "Kamu akan keluar dari sistem perpustakaan",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#4f7fff',
                cancelButtonColor: '#ef4444',
                background: '#ffffff',
                color: '#0f172a',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-4'
                }
            }).then((result) => {
                if (result.isConfirmed) {

                    Swal.fire({
                        title: 'Logging out...',
                        text: 'Sampai jumpa 👋',
                        icon: 'success',
                        timer: 1200,
                        showConfirmButton: false,
                        background: '#ffffff'
                    });

                    setTimeout(() => {
                        document.getElementById('logout-form').submit();
                    }, 900);
                }
            });

        });
    </script>
</body>

</html>