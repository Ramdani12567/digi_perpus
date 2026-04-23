@extends('layouts.admin')

@section('title', 'Tambah Anggota')

@section('content')

<style>
    .edit-layout {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 900px) {
        .edit-layout {
            grid-template-columns: 1fr;
        }
    }

    .form-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.06);
        box-shadow: 0 1px 4px rgba(0,0,0,0.04), 0 4px 24px rgba(0,0,0,0.03);
        overflow: hidden;
    }

    .card-header-bar {
        padding: 20px 24px;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .card-header-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .card-header-title {
        font-size: 15px;
        font-weight: 800;
        color: #111827;
    }

    .card-header-sub {
        font-size: 12px;
        color: #9ca3af;
        margin-top: 1px;
    }

    .card-body-form {
        padding: 24px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #374151;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .req {
        color: #e11d48;
    }

    .form-control {
        width: 100%;
        padding: 11px 14px;
        border: 1.5px solid #e5e7eb;
        border-radius: 11px;
        font-size: 13.5px;
        outline: none;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #4f7fff;
        box-shadow: 0 0 0 3px rgba(79,127,255,0.12);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 90px;
    }

    .field-error {
        font-size: 11px;
        color: #e11d48;
        margin-top: 5px;
    }

    .form-footer {
        padding: 18px 24px;
        border-top: 1px solid #f3f4f6;
        display: flex;
        justify-content: space-between;
        gap: 12px;
    }

    .btn-cancel {
        padding: 10px 18px;
        border-radius: 10px;
        background: #f3f4f6;
        color: #6b7280;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-submit {
        padding: 11px 22px;
        border-radius: 10px;
        background: #4f7fff;
        color: white;
        border: none;
        font-weight: 700;
        cursor: pointer;
    }

    .profile-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.06);
        padding: 28px 20px;
        text-align: center;
    }

    .profile-avatar {
        width: 72px;
        height: 72px;
        border-radius: 20px;
        background: linear-gradient(135deg, #4f7fff, #8b5cf6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 26px;
        font-weight: 800;
        margin: 0 auto 14px;
    }

    .profile-name {
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .tips-card {
        margin-top: 20px;
        background: rgba(79,127,255,0.05);
        border: 1px solid rgba(79,127,255,0.15);
        border-radius: 14px;
        padding: 16px;
    }
</style>

<div style="display:flex; gap:8px; margin-bottom:22px; font-size:13px;">
    <a href="{{ route('admin.members.index') }}"
       style="color:#4f7fff; text-decoration:none; font-weight:600;">
        Kelola Anggota
    </a>
    <span>/</span>
    <span>Tambah Anggota</span>
</div>

<form action="{{ route('admin.members.store') }}" method="POST">
    @csrf

    <div class="edit-layout">

        {{-- FORM --}}
        <div>
            <div class="form-card">

                <div class="card-header-bar">
                    <div class="card-header-icon"
                         style="background:rgba(79,127,255,0.1); color:#4f7fff;">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div>
                        <div class="card-header-title">Tambah Anggota</div>
                        <div class="card-header-sub">
                            Tambahkan data siswa perpustakaan
                        </div>
                    </div>
                </div>

                <div class="card-body-form">

                    {{-- Username --}}
                    <div class="form-group">
                        <label class="form-label">
                            Username <span class="req">*</span>
                        </label>
                        <input type="text"
                               name="username"
                               class="form-control"
                               value="{{ old('username') }}"
                               required>

                        @error('username')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="form-group">
                        <label class="form-label">
                            Password <span class="req">*</span>
                        </label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               required>

                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nama --}}
                    <div class="form-group">
                        <label class="form-label">
                            Nama Lengkap <span class="req">*</span>
                        </label>
                        <input type="text"
                               name="nama_lengkap"
                               class="form-control"
                               value="{{ old('nama_lengkap') }}"
                               required>

                        @error('nama_lengkap')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- NISN + Kelas --}}
                    <div class="form-row">

                        <div class="form-group">
                            <label class="form-label">
                                NISN <span class="req">*</span>
                            </label>
                            <input type="text"
                                   name="nisn"
                                   class="form-control"
                                   value="{{ old('nisn') }}"
                                   required>

                            @error('nisn')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Kelas <span class="req">*</span>
                            </label>
                            <input type="text"
                                   name="kelas"
                                   class="form-control"
                                   value="{{ old('kelas') }}"
                                   required>

                            @error('kelas')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- Email + Telepon --}}
                    <div class="form-row">

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email') }}">

                            @error('email')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">No. Telepon</label>
                            <input type="text"
                                   name="nomor_telepon"
                                   class="form-control"
                                   value="{{ old('nomor_telepon') }}">

                            @error('nomor_telepon')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- Alamat --}}
                    <div class="form-group">
                        <label class="form-label">
                            Alamat <span class="req">*</span>
                        </label>
                        <textarea name="alamat"
                                  class="form-control"
                                  required>{{ old('alamat') }}</textarea>

                        @error('alamat')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="form-footer">
                    <a href="{{ route('admin.members.index') }}"
                       class="btn-cancel">
                        Kembali
                    </a>

                    <button type="submit" class="btn-submit">
                        Simpan
                    </button>
                </div>

            </div>
        </div>

        {{-- SIDE --}}
        <div>
            @php
                $name = old('nama_lengkap', 'Nama Siswa');
                $initial = strtoupper(substr($name, 0, 2));
            @endphp

            <div class="profile-card">
                <div class="profile-avatar">{{ $initial }}</div>
                <div class="profile-name">{{ $name }}</div>
                <p style="font-size:12px; color:#9ca3af;">
                    Preview anggota baru
                </p>
            </div>

            <div class="tips-card">
                <strong>Info:</strong><br><br>
                • NISN terdiri dari 10 digit unik<br>
                • Password minimal 6 karakter<br>
                • Username harus unik<br>
                • Field bertanda * wajib diisi
            </div>
        </div>

    </div>
</form>

@endsection