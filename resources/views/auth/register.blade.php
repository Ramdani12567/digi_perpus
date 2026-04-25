@extends('layouts.app')
@section('content')

<div class="auth-wrapper d-flex align-items-center justify-content-center min-vh-100 px-3"
     style="background: linear-gradient(135deg,#4e54c8,#8f94fb);">

    <div class="auth-box shadow-lg rounded-4 overflow-hidden d-flex flex-column flex-md-row bg-white"
         style="max-width: 900px; width: 100%;">

        <!-- LEFT -->
        <div class="auth-left d-none d-md-flex flex-column justify-content-center text-white p-5"
             style="background: linear-gradient(135deg,#4e54c8,#6a11cb); width: 45%;">

            <h2 class="fw-bold">📖 DEPPRIDE Library</h2>
            <p class="mt-2 opacity-75">
                Daftar sekarang dan dapatkan akses ribuan koleksi buku digital & offline dengan mudah.
            </p>

            <div class="mt-4 small opacity-75">
                ✔ Akses buku gratis <br>
                ✔ Riwayat peminjaman otomatis <br>
                ✔ Sistem cepat & modern
            </div>
        </div>

        <!-- RIGHT -->
        <div class="auth-right p-4 p-md-5" style="flex: 1;">

            <h4 class="fw-bold mb-1">Buat Akun</h4>
            <p class="text-muted small mb-4">Isi data diri kamu untuk mulai bergabung</p>

            {{-- ERROR HANDLER (WAJIB) --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="register-form" action="{{ route('register') }}" method="POST">
                @csrf

                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control rounded-3 py-2" placeholder="Nama Lengkap" required>
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="username" class="form-control rounded-3 py-2" placeholder="Username" required>
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="nisn" class="form-control rounded-3 py-2" placeholder="NISN" required>
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="kelas" class="form-control rounded-3 py-2" placeholder="Kelas" required>
                    </div>
                </div>

                <div class="mt-2">
                    <input type="email" name="email" class="form-control rounded-3 py-2" placeholder="Email Aktif" required>
                </div>

                <div class="mt-2">
                    <textarea name="alamat" class="form-control rounded-3 py-2" rows="2" placeholder="Alamat" required></textarea>
                </div>

                <div class="mt-2">
                    <input type="text" name="nomor_telepon" class="form-control rounded-3 py-2" placeholder="Nomor Telepon" required>
                </div>

                <div class="row g-2 mt-2">
                    <div class="col-md-6">
                        <input type="password" name="password" class="form-control rounded-3 py-2" placeholder="Password" required>
                    </div>
                    <div class="col-md-6">
                        <input type="password" name="password_confirmation" class="form-control rounded-3 py-2" placeholder="Konfirmasi Password" required>
                    </div>
                </div>

                <button id="btn-register"
                        class="btn btn-primary w-100 mt-3 py-2 rounded-3 fw-semibold"
                        type="submit">

                    <span id="btn-text">Daftar Sekarang</span>
                    <span id="btn-loading" class="spinner-border spinner-border-sm d-none"></span>

                </button>

                <p class="text-center mt-3 small text-muted">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Login</a>
                </p>
            </form>

        </div>
    </div>

</div>

{{-- UX LOADING --}}
<script>
document.getElementById('register-form').addEventListener('submit', function () {
    document.getElementById('btn-text').classList.add('d-none');
    document.getElementById('btn-loading').classList.remove('d-none');
});
</script>

@endsection