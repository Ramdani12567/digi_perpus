@extends('layouts.admin')

@section('title', 'Edit Anggota')

@section('content')

<style>
    .edit-layout {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 900px) { .edit-layout { grid-template-columns: 1fr; } }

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
        display: flex; align-items: center; gap: 12px;
    }

    .card-header-icon {
        width: 38px; height: 38px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 15px; flex-shrink: 0;
    }

    .card-header-title { font-size: 15px; font-weight: 800; color: #111827; letter-spacing: -0.01em; }
    .card-header-sub   { font-size: 12px; color: #9ca3af; margin-top: 1px; }

    .card-body-form { padding: 24px; }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .form-group { margin-bottom: 20px; }
    .form-group:last-child { margin-bottom: 0; }

    .form-label {
        display: block;
        font-size: 12px; font-weight: 700;
        color: #374151; text-transform: uppercase;
        letter-spacing: 0.07em; margin-bottom: 7px;
    }

    .form-label .req { color: #e11d48; margin-left: 2px; }

    .form-control {
        width: 100%;
        padding: 11px 14px;
        border: 1.5px solid #e5e7eb;
        border-radius: 11px;
        font-size: 13.5px; color: #111827;
        font-family: inherit; background: #fff;
        transition: border-color 0.15s, box-shadow 0.15s;
        outline: none; box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #4f7fff;
        box-shadow: 0 0 0 3px rgba(79,127,255,0.12);
    }

    .form-control::placeholder { color: #c4c9d4; }

    textarea.form-control { resize: vertical; min-height: 90px; }

    .input-with-icon {
        position: relative;
    }

    .input-with-icon .form-control { padding-left: 40px; }

    .input-icon {
        position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
        color: #9ca3af; font-size: 12px; pointer-events: none;
    }

    .field-error { font-size: 11.5px; color: #e11d48; margin-top: 5px; font-weight: 500; }

    .form-footer {
        padding: 18px 24px;
        border-top: 1px solid #f3f4f6;
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
    }

    .btn-cancel {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 10px 18px; border-radius: 10px;
        font-size: 13.5px; font-weight: 600;
        color: #6b7280; background: #f3f4f6;
        text-decoration: none; border: none; cursor: pointer;
        transition: all 0.15s;
    }
    .btn-cancel:hover { background: #e5e7eb; color: #374151; }

    .btn-submit {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 11px 22px; border-radius: 10px;
        font-size: 13.5px; font-weight: 700;
        color: #fff; background: #4f7fff;
        border: none; cursor: pointer;
        transition: all 0.18s;
        box-shadow: 0 4px 14px rgba(79,127,255,0.3);
    }
    .btn-submit:hover { background: #3b6fff; transform: translateY(-1px); }
    .btn-submit:active { transform: translateY(0); }

    /* Side panel */
    .side-panel { display: flex; flex-direction: column; gap: 20px; }

    /* Profile card */
    .profile-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.06);
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        overflow: hidden;
        text-align: center;
        padding: 28px 20px 22px;
    }

    .profile-avatar {
        width: 72px; height: 72px; border-radius: 20px;
        display: flex; align-items: center; justify-content: center;
        font-size: 26px; font-weight: 800; color: #fff;
        margin: 0 auto 14px;
        box-shadow: 0 6px 20px rgba(79,127,255,0.3);
        background: linear-gradient(135deg, #4f7fff, #8b5cf6);
    }

    .profile-name  { font-size: 15px; font-weight: 800; color: #111827; margin-bottom: 4px; }
    .profile-nisn  {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 12px; font-weight: 600; color: #6b7280;
        background: #f3f4f6; border: 1px solid #e5e7eb;
        padding: 4px 10px; border-radius: 8px; margin-bottom: 14px;
    }

    .profile-divider { border: none; border-top: 1px solid #f3f4f6; margin: 14px 0; }

    .profile-meta-item {
        display: flex; align-items: center; justify-content: space-between;
        font-size: 12px; padding: 6px 0;
    }

    .profile-meta-label { color: #9ca3af; font-weight: 600; }
    .profile-meta-value { color: #374151; font-weight: 700; text-align: right; max-width: 150px; word-break: break-all; }

    /* Status pill */
    .status-pill {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 10.5px; font-weight: 700;
        padding: 4px 10px; border-radius: 20px;
        text-transform: uppercase; letter-spacing: 0.05em;
    }
    .status-pill::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; }
    .status-aktif   { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
    .status-pending { background: #f3f4f6; color: #6b7280; border: 1px solid #e5e7eb; }

    /* Tips */
    .tips-card {
        background: rgba(79,127,255,0.05);
        border: 1px solid rgba(79,127,255,0.15);
        border-radius: 14px; padding: 16px;
    }
    .tips-title { font-size: 12px; font-weight: 700; color: #4f7fff; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.06em; }
    .tip-item { display: flex; align-items: flex-start; gap: 8px; font-size: 12px; color: #6b7280; margin-bottom: 7px; line-height: 1.5; }
    .tip-item:last-child { margin-bottom: 0; }
    .tip-item i { color: #4f7fff; margin-top: 2px; font-size: 10px; flex-shrink: 0; }
</style>

{{-- Breadcrumb --}}
<div style="display:flex; align-items:center; gap:8px; margin-bottom:22px; font-size:13px; color:#9ca3af;">
    <a href="{{ route('admin.members.index') }}" style="color:#4f7fff; text-decoration:none; font-weight:600;">Kelola Anggota</a>
    <i class="fas fa-chevron-right" style="font-size:9px;"></i>
    <span style="color:#374151; font-weight:600;">Edit Anggota</span>
</div>

<form action="{{ route('admin.members.update', $member->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="edit-layout">

        {{-- ── Left: Form ── --}}
        <div>
            <div class="form-card">
                <div class="card-header-bar">
                    <div class="card-header-icon" style="background:rgba(79,127,255,0.1); color:#4f7fff;">
                        <i class="fas fa-pencil"></i>
                    </div>
                    <div>
                        <div class="card-header-title">Informasi Anggota</div>
                        <div class="card-header-sub">Perbarui data siswa perpustakaan</div>
                    </div>
                </div>

                <div class="card-body-form">

                    {{-- Nama Lengkap --}}
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="req">*</span></label>
                        <div class="input-with-icon">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" name="nama_lengkap" class="form-control"
                                   value="{{ old('nama_lengkap', $member->nama_lengkap) }}"
                                   placeholder="Nama lengkap siswa…" required>
                        </div>
                        @error('nama_lengkap') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    {{-- NISN & Kelas --}}
                    <div class="form-row">
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">NISN <span class="req">*</span></label>
                            <div class="input-with-icon">
                                <i class="fas fa-hashtag input-icon"></i>
                                <input type="text" name="nisn" class="form-control"
                                       value="{{ old('nisn', $member->nisn) }}"
                                       placeholder="10 digit NISN…"
                                       maxlength="10" required>
                            </div>
                            @error('nisn') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">Kelas <span class="req">*</span></label>
                            <div class="input-with-icon">
                                <i class="fas fa-chalkboard input-icon"></i>
                                <input type="text" name="kelas" class="form-control"
                                       value="{{ old('kelas', $member->kelas) }}"
                                       placeholder="mis. X-IPA-1…" required>
                            </div>
                            @error('kelas') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Email & Telepon --}}
                    <div class="form-row" style="margin-top:20px;">
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">Email</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" name="email" class="form-control"
                                       value="{{ old('email', $member->email) }}"
                                       placeholder="email@siswa.id">
                            </div>
                            @error('email') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">No. Telepon</label>
                            <div class="input-with-icon">
                                <i class="fas fa-phone input-icon"></i>
                                <input type="text" name="nomor_telepon" class="form-control"
                                       value="{{ old('nomor_telepon', $member->nomor_telepon) }}"
                                       placeholder="08xx-xxxx-xxxx">
                            </div>
                            @error('nomor_telepon') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div class="form-group" style="margin-top:20px;">
                        <label class="form-label">Alamat <span class="req">*</span></label>
                        <textarea name="alamat" class="form-control"
                                  placeholder="Alamat lengkap siswa…" required>{{ old('alamat', $member->alamat) }}</textarea>
                        @error('alamat') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                </div>

                <div class="form-footer">
                    <a href="{{ route('admin.members.index') }}" class="btn-cancel">
                        <i class="fas fa-arrow-left" style="font-size:11px;"></i> Kembali
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-check" style="font-size:11px;"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>

        {{-- ── Right: Profile preview + Tips ── --}}
        <div class="side-panel">

            {{-- Profile card --}}
            <div class="profile-card">
                @php
                    $name    = $member->nama_lengkap ?? $member->user->name ?? '-';
                    $initial = strtoupper(substr($name, 0, 2));
                    $verified = $member->user->email_verified_at ?? null;
                @endphp

                <div class="profile-avatar">{{ $initial }}</div>
                <div class="profile-name">{{ $name }}</div>
                <div class="profile-nisn">
                    <i class="fas fa-hashtag" style="font-size:9px;"></i>
                    {{ $member->nisn ?? '—' }}
                </div>

                <div>
                    @if($verified)
                        <span class="status-pill status-aktif">Aktif</span>
                    @else
                        <span class="status-pill status-pending">Belum Verifikasi</span>
                    @endif
                </div>

                <hr class="profile-divider">

                <div>
                    @if($member->kelas)
                    <div class="profile-meta-item">
                        <span class="profile-meta-label"><i class="fas fa-chalkboard" style="width:14px;"></i> Kelas</span>
                        <span class="profile-meta-value">{{ $member->kelas }}</span>
                    </div>
                    @endif

                    @if($member->nomor_telepon)
                    <div class="profile-meta-item">
                        <span class="profile-meta-label"><i class="fas fa-phone" style="width:14px;"></i> Telp</span>
                        <span class="profile-meta-value">{{ $member->nomor_telepon }}</span>
                    </div>
                    @endif

                    @if($member->email ?? $member->user->email ?? null)
                    <div class="profile-meta-item">
                        <span class="profile-meta-label"><i class="fas fa-envelope" style="width:14px;"></i> Email</span>
                        <span class="profile-meta-value">{{ $member->email ?? $member->user->email }}</span>
                    </div>
                    @endif

                    @if($member->created_at ?? null)
                    <div class="profile-meta-item">
                        <span class="profile-meta-label"><i class="fas fa-calendar" style="width:14px;"></i> Daftar</span>
                        <span class="profile-meta-value">{{ \Carbon\Carbon::parse($member->created_at)->isoFormat('D MMM Y') }}</span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Tips --}}
            <div class="tips-card">
                <div class="tips-title"><i class="fas fa-lightbulb" style="margin-right:6px;"></i>Info</div>
                <div class="tip-item"><i class="fas fa-circle-check"></i> NISN terdiri dari 10 digit angka unik per siswa.</div>
                <div class="tip-item"><i class="fas fa-circle-check"></i> Perubahan email tidak mereset status verifikasi akun.</div>
                <div class="tip-item"><i class="fas fa-circle-check"></i> Gunakan fitur Reset Password untuk mengatur ulang kata sandi.</div>
                <div class="tip-item"><i class="fas fa-circle-check"></i> Field bertanda <span style="color:#e11d48; font-weight:700;">*</span> wajib diisi.</div>
            </div>

        </div>
    </div>
</form>

@endsection