@extends('layouts.app')
@section('content')

<div class="auth-wrapper d-flex align-items-center justify-content-center">

    <div class="auth-box">

        <!-- LEFT (Branding) -->
        <div class="auth-left d-none d-md-flex">
            <div>
                <h2 class="fw-bold mb-2">📚 DEPPRIDE</h2>
                <p class="text-muted small">
                    Sistem Perpustakaan Digital modern untuk mengelola buku dan peminjaman dengan mudah.
                </p>
            </div>
        </div>

        <!-- RIGHT (Form) -->
        <div class="auth-right">
            <h4 class="fw-bold mb-3">Login</h4>
            <p class="text-muted small mb-4">Masuk ke akun kamu</p>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>

                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>

                <button class="btn btn-primary w-100">Masuk</button>

                <p class="text-center mt-3 small">
                    Belum punya akun? 
                    <a href="{{ route('register') }}">Daftar</a>
                </p>
            </form>
        </div>

    </div>

</div>

@endsection