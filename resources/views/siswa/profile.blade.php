@extends('layouts.app')

@section('content')

<style>
    .profile-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .profile-header {
        background: linear-gradient(135deg, #4f7fff, #6a8dff);
        height: 140px;
        position: relative;
    }

    .profile-avatar-wrapper {
        position: relative;
        margin-top: -55px;
        text-align: center;
    }

    .profile-avatar {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        border: 5px solid #fff;
        object-fit: cover;
        background: #f3f4f6;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .avatar-placeholder {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        border: 5px solid #fff;
        background: #4f7fff;
        color: white;
        font-size: 42px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: auto;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .upload-label {
        display: inline-block;
        margin-top: 12px;
        font-size: 13px;
        font-weight: 600;
        color: #4f7fff;
        cursor: pointer;
    }

    .info-label {
        font-size: 12px;
        color: #9ca3af;
        margin-bottom: 4px;
    }

    .info-value {
        font-weight: 700;
        color: #111827;
        margin-bottom: 16px;
    }

    .section-title {
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 24px;
        color: #111827;
    }

    .stat-box {
        border-radius: 14px;
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #eef2f7;
        text-align: center;
    }

    .stat-number {
        font-size: 24px;
        font-weight: 800;
        color: #111827;
    }

    .stat-label {
        font-size: 13px;
        color: #6b7280;
    }
</style>

<div class="row">

    {{-- LEFT SIDE --}}
    <div class="col-md-4 mb-4">

        <div class="card profile-card">

            <div class="profile-header"></div>

            <div class="card-body">

                <div class="profile-avatar-wrapper">

                    {{-- FOTO PROFILE --}}
                    @if($user->foto_profile)
                    <img
                        src="{{ asset('storage/' . $user->foto_profile) }}"
                        class="profile-avatar"
                        alt="Profile">
                    @else
                    <div class="avatar-placeholder">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    @endif

                    <form
                        action="{{ route('siswa.profile.update') }}"
                        method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <label for="foto_profile" class="upload-label">
                            📷 Upload Foto Profil
                        </label>

                        <input
                            type="file"
                            name="foto_profile"
                            id="foto_profile"
                            class="form-control mt-2">
                </div>

                <div class="text-center mt-3">
                    <h4 class="fw-bold mb-1">
                        {{ Auth::user()->name }}
                    </h4>

                    <p class="text-muted small mb-0">
                        {{ ucfirst(Auth::user()->role) }}
                    </p>
                </div>

                <hr class="my-4">

                <div>
                    <div class="info-label">NISN</div>
                    <div class="info-value">
                        {{ Auth::user()->member->nisn ?? '-' }}
                    </div>

                    <div class="info-label">Username</div>
                    <div class="info-value">
                        {{ Auth::user()->username }}
                    </div>

                    <div class="info-label">Email</div>
                    <div class="info-value">
                        {{ Auth::user()->email ?? '-' }}
                    </div>
                </div>

            </div>
        </div>

    </div>


    {{-- RIGHT SIDE --}}
    <div class="col-md-8">

        {{-- STATS --}}
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-box">
                    <div class="stat-number">
                        {{ $total_pinjaman ?? 0 }}
                    </div>
                    <div class="stat-label">
                        Total Pinjaman
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-box">
                    <div class="stat-number">
                        {{ $wishlist_count ?? 0 }}
                    </div>
                    <div class="stat-label">
                        Wishlist
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-box">
                    <div class="stat-number">
                        Rp {{ number_format($total_denda ?? 0) }}
                    </div>
                    <div class="stat-label">
                        Total Denda
                    </div>
                </div>
            </div>
        </div>

        {{-- FORM --}}
        <div class="card profile-card">
            <div class="card-body p-4">

                <div class="section-title">
                    Pengaturan Akun
                </div>

                {{-- FLASH --}}
                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ Auth::user()->name }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Kosongkan jika tidak ingin mengganti">
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control">
                </div>

                <button class="btn btn-primary px-4 rounded-pill">
                    Simpan Perubahan
                </button>

                </form>

            </div>
        </div>

    </div>

</div>

@endsection