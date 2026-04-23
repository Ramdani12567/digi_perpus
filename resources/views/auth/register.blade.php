@extends('layouts.app')
@section('content')

<div class="auth-wrapper d-flex align-items-center justify-content-center">

    <div class="auth-box">

        <!-- LEFT -->
        <div class="auth-left d-none d-md-flex">
            <div>
                <h2 class="fw-bold mb-2">📖 Join DEPPRIDE</h2>
                <p class="text-muted small">
                    Daftar sebagai anggota perpustakaan dan nikmati kemudahan akses buku.
                </p>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="auth-right">
            <h4 class="fw-bold mb-3">Registrasi</h4>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-2">
                    <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
                </div>

                <div class="mb-2">
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>

                <div class="mb-2">
                    <input type="text" name="nisn" class="form-control" placeholder="NISN" required>
                </div>

                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>

                <button class="btn btn-primary w-100">Daftar</button>
            </form>
        </div>

    </div>

</div>

@endsection