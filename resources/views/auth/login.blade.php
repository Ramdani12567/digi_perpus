@extends('layouts.app')
@section('content')

<div class="auth-wrapper d-flex align-items-center justify-content-center min-vh-100 px-3"
     style="background: linear-gradient(135deg,#4e54c8,#8f94fb);">

    <div class="auth-box d-flex flex-column flex-md-row bg-white shadow-lg rounded-4 overflow-hidden"
         style="max-width: 980px; width: 100%;">

        <!-- LEFT -->
        <div class="auth-left d-none d-md-flex flex-column justify-content-center text-white p-5"
             style="background: linear-gradient(135deg,#4e54c8,#6a11cb); width: 50%;">

            <h2 class="fw-bold">📚 DEPPRIDE</h2>
            <p class="mt-2 opacity-75">
                Sistem perpustakaan digital modern untuk memudahkan siswa
                meminjam buku, melihat riwayat, wishlist, dan notifikasi pengembalian.
            </p>

            <div class="mt-4 small opacity-75">
                ✔ Peminjaman Buku Online <br>
                ✔ Wishlist Buku Favorit <br>
                ✔ Notifikasi Pengembalian <br>
                ✔ Riwayat & Denda Otomatis
            </div>
        </div>

        <!-- RIGHT -->
        <div class="auth-right p-4 p-md-5" style="flex: 1;">

            <h4 class="fw-bold mb-1">Selamat Datang 👋</h4>
            <p class="text-muted small mb-4">Masuk ke akun perpustakaan kamu</p>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <input type="text"
                           name="username"
                           class="form-control rounded-3 py-2"
                           placeholder="Username"
                           required>
                </div>

                <div class="mb-3">
                    <input type="password"
                           name="password"
                           class="form-control rounded-3 py-2"
                           placeholder="Password"
                           required>
                </div>

                <button class="btn btn-primary w-100 py-2 rounded-3 fw-semibold">
                    Masuk Sekarang
                </button>

                <p class="text-center mt-3 small text-muted">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">
                        Daftar di sini
                    </a>
                </p>
            </form>

        </div>

    </div>
</div>

@endsection