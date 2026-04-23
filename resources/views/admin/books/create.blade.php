@extends('layouts.admin')

@section('title', 'Tambah Buku')

@section('content')

<style>
    .edit-layout {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 900px) {
        .edit-layout { grid-template-columns: 1fr; }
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
        display: flex; align-items: center; gap: 12px;
    }

    .card-header-icon {
        width: 38px; height: 38px;
        background: rgba(79,127,255,0.1);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: #4f7fff; font-size: 15px; flex-shrink: 0;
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
        color: #374151;
        text-transform: uppercase; letter-spacing: 0.07em;
        margin-bottom: 7px;
    }

    .form-label .req { color: #e11d48; margin-left: 2px; }

    .form-control {
        width: 100%;
        padding: 11px 14px;
        border: 1.5px solid #e5e7eb;
        border-radius: 11px;
        font-size: 13.5px;
        color: #111827;
        font-family: inherit;
        background: #fff;
        transition: border-color 0.15s, box-shadow 0.15s;
        outline: none;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #4f7fff;
        box-shadow: 0 0 0 3px rgba(79,127,255,0.12);
    }

    .form-control::placeholder { color: #c4c9d4; }

    select.form-control {
        appearance: none; cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 14px center; padding-right: 38px;
    }

    .input-prefix {
        display: flex; align-items: center;
        border: 1.5px solid #e5e7eb;
        border-radius: 11px; overflow: hidden;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    .input-prefix:focus-within {
        border-color: #4f7fff;
        box-shadow: 0 0 0 3px rgba(79,127,255,0.12);
    }

    .prefix-label {
        padding: 11px 13px;
        background: #f9fafb;
        font-size: 12.5px; font-weight: 700; color: #9ca3af;
        border-right: 1.5px solid #e5e7eb;
        white-space: nowrap; flex-shrink: 0;
    }

    .input-prefix .form-control { border: none; border-radius: 0; box-shadow: none !important; background: transparent; }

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

    .cover-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.06);
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .cover-card .card-header-bar { padding: 16px 20px; }
    .cover-card-body { padding: 20px; }

    /* Upload zone */
    .upload-zone {
        border: 1.5px dashed #d1d5db;
        border-radius: 12px;
        padding: 32px 16px;
        text-align: center;
        cursor: pointer;
        transition: all 0.18s;
        background: #fafafa;
        position: relative;
        margin-bottom: 0;
    }

    .upload-zone:hover, .upload-zone.drag-over {
        border-color: #4f7fff;
        background: rgba(79,127,255,0.04);
    }

    .upload-zone input[type=file] {
        position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
    }

    .upload-zone-icon {
        width: 48px; height: 48px;
        background: rgba(79,127,255,0.1);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        color: #4f7fff; font-size: 20px;
        margin: 0 auto 12px;
    }

    .upload-zone-text { font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 4px; }
    .upload-zone-sub  { font-size: 11.5px; color: #9ca3af; }

    /* Preview */
    #previewWrap {
        display: none;
        margin-top: 16px;
        position: relative;
    }

    #previewWrap img {
        width: 100%; aspect-ratio: 3/4;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        display: block;
    }

    .preview-badge {
        position: absolute; top: 8px; left: 8px;
        background: #16a34a; color: #fff;
        font-size: 10px; font-weight: 700;
        padding: 3px 8px; border-radius: 6px;
        text-transform: uppercase; letter-spacing: 0.05em;
    }

    .btn-remove-preview {
        position: absolute; top: 8px; right: 8px;
        width: 26px; height: 26px;
        background: rgba(0,0,0,0.5); color: #fff;
        border: none; border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; cursor: pointer;
        transition: background 0.15s;
    }
    .btn-remove-preview:hover { background: rgba(225,29,72,0.85); }

    /* Progress steps */
    .steps-bar {
        display: flex; align-items: center; gap: 0;
        background: #fff;
        border-radius: 14px;
        border: 1px solid rgba(0,0,0,0.06);
        padding: 14px 18px;
        margin-bottom: 24px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.03);
    }

    .step-item {
        display: flex; align-items: center; gap: 8px;
        font-size: 12px; font-weight: 600; color: #d1d5db;
    }

    .step-item.active { color: #4f7fff; }
    .step-item.done   { color: #16a34a; }

    .step-dot {
        width: 22px; height: 22px; border-radius: 50%;
        background: #f3f4f6; color: #9ca3af;
        display: flex; align-items: center; justify-content: center;
        font-size: 10px; font-weight: 800; flex-shrink: 0;
        border: 1.5px solid #e5e7eb;
    }

    .step-item.active .step-dot { background: rgba(79,127,255,0.1); color: #4f7fff; border-color: rgba(79,127,255,0.3); }

    .step-divider { flex: 1; height: 1px; background: #f0f0f0; margin: 0 10px; }

    /* Tips card */
    .tips-card {
        background: rgba(79,127,255,0.05);
        border: 1px solid rgba(79,127,255,0.15);
        border-radius: 14px;
        padding: 16px;
    }
    .tips-title { font-size: 12px; font-weight: 700; color: #4f7fff; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.06em; }
    .tip-item { display: flex; align-items: flex-start; gap: 8px; font-size: 12px; color: #6b7280; margin-bottom: 7px; line-height: 1.5; }
    .tip-item:last-child { margin-bottom: 0; }
    .tip-item i { color: #4f7fff; margin-top: 2px; font-size: 10px; flex-shrink: 0; }
</style>

{{-- Breadcrumb --}}
<div style="display:flex; align-items:center; gap:8px; margin-bottom:22px; font-size:13px; color:#9ca3af;">
    <a href="{{ route('admin.books.index') }}" style="color:#4f7fff; text-decoration:none; font-weight:600;">Kelola Buku</a>
    <i class="fas fa-chevron-right" style="font-size:9px;"></i>
    <span style="color:#374151; font-weight:600;">Tambah Buku</span>
</div>

<form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" id="createForm">
    @csrf

    <div class="edit-layout">

        {{-- ── Left: Form Fields ── --}}
        <div>
            <div class="form-card">
                <div class="card-header-bar">
                    <div class="card-header-icon">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div>
                        <div class="card-header-title">Informasi Buku</div>
                        <div class="card-header-sub">Lengkapi detail koleksi baru</div>
                    </div>
                </div>

                <div class="card-body-form">

                    {{-- Judul --}}
                    <div class="form-group">
                        <label class="form-label">Judul Buku <span class="req">*</span></label>
                        <input type="text" name="judul" class="form-control"
                               value="{{ old('judul') }}"
                               placeholder="Masukkan judul buku…" required>
                        @error('judul') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    {{-- Penulis --}}
                    <div class="form-group">
                        <label class="form-label">Nama Penulis <span class="req">*</span></label>
                        <input type="text" name="penulis" class="form-control"
                               value="{{ old('penulis') }}"
                               placeholder="Nama pengarang buku…" required>
                        @error('penulis') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    {{-- Genre & Stok --}}
                    <div class="form-row">
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">Genre <span class="req">*</span></label>
                            <select name="genre" class="form-control" required>
                                <option value="" disabled {{ old('genre') ? '' : 'selected' }}>Pilih genre…</option>
                                @foreach(['Fiksi','Teknologi','Sejarah','Edukasi','Sains','Bisnis','Sastra','Lainnya'] as $g)
                                <option value="{{ $g }}" {{ old('genre') == $g ? 'selected' : '' }}>{{ $g }}</option>
                                @endforeach
                            </select>
                            @error('genre') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">Stok <span class="req">*</span></label>
                            <input type="number" name="stok" class="form-control" min="0"
                                   value="{{ old('stok') }}"
                                   placeholder="0" required>
                            @error('stok') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Harga --}}
                    <div class="form-group" style="margin-top:20px;">
                        <label class="form-label">
                            Harga Aset <span class="req">*</span>
                            <span style="font-weight:400; color:#9ca3af; text-transform:none; font-size:11px; letter-spacing:0; margin-left:4px;">— untuk perhitungan denda kehilangan</span>
                        </label>
                        <div class="input-prefix">
                            <span class="prefix-label">Rp</span>
                            <input type="number" name="harga_buku" class="form-control" min="0"
                                   value="{{ old('harga_buku') }}"
                                   placeholder="0" required>
                        </div>
                        @error('harga_buku') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                </div>

                <div class="form-footer">
                    <a href="{{ route('admin.books.index') }}" class="btn-cancel">
                        <i class="fas fa-arrow-left" style="font-size:11px;"></i> Kembali
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-floppy-disk" style="font-size:12px;"></i> Simpan Buku
                    </button>
                </div>
            </div>
        </div>

        {{-- ── Right: Cover & Tips ── --}}
        <div class="side-panel">

            {{-- Cover upload --}}
            <div class="cover-card">
                <div class="card-header-bar">
                    <div class="card-header-icon" style="background:rgba(139,92,246,0.1); color:#8b5cf6;">
                        <i class="fas fa-image"></i>
                    </div>
                    <div>
                        <div class="card-header-title">Sampul Buku</div>
                        <div class="card-header-sub">Foto / gambar cover <span style="color:#d1d5db;">(Opsional)</span></div>
                    </div>
                </div>

                <div class="cover-card-body">
                    <div class="upload-zone" id="uploadZone">
                        <input type="file" name="image" accept="image/*" id="imageInput">
                        <div class="upload-zone-icon"><i class="fas fa-cloud-arrow-up"></i></div>
                        <div class="upload-zone-text">Klik atau seret gambar ke sini</div>
                        <div class="upload-zone-sub">PNG, JPG, WEBP · Maks. 2MB</div>
                    </div>

                    <div id="previewWrap">
                        <span class="preview-badge"><i class="fas fa-check" style="font-size:9px; margin-right:3px;"></i>Terpilih</span>
                        <button type="button" class="btn-remove-preview" id="removePreview" title="Hapus pilihan">
                            <i class="fas fa-xmark"></i>
                        </button>
                        <img id="previewImg" src="" alt="Preview">
                    </div>
                </div>
            </div>

            {{-- Tips --}}
            <div class="tips-card">
                <div class="tips-title"><i class="fas fa-lightbulb" style="margin-right:6px;"></i>Tips Pengisian</div>
                <div class="tip-item"><i class="fas fa-circle-check"></i> Gunakan gambar rasio 3:4 agar tampil proporsional di katalog.</div>
                <div class="tip-item"><i class="fas fa-circle-check"></i> Ukuran ideal gambar 400×600 px ke atas.</div>
                <div class="tip-item"><i class="fas fa-circle-check"></i> Stok 0 otomatis menjadikan status buku <em>Habis</em>.</div>
                <div class="tip-item"><i class="fas fa-circle-check"></i> Harga aset dipakai menghitung denda jika buku hilang.</div>
                <div class="tip-item"><i class="fas fa-circle-check"></i> Semua field bertanda <span style="color:#e11d48; font-weight:700;">*</span> wajib diisi.</div>
            </div>

        </div>
    </div>
</form>

<script>
    const imageInput = document.getElementById('imageInput');
    const previewWrap = document.getElementById('previewWrap');
    const previewImg  = document.getElementById('previewImg');
    const removeBtn   = document.getElementById('removePreview');
    const uploadZone  = document.getElementById('uploadZone');

    imageInput.addEventListener('change', function () {
        if (!this.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => {
            previewImg.src = e.target.result;
            previewWrap.style.display = 'block';
            uploadZone.style.display = 'none';
        };
        reader.readAsDataURL(this.files[0]);
    });

    removeBtn.addEventListener('click', () => {
        imageInput.value = '';
        previewWrap.style.display = 'none';
        previewImg.src = '';
        uploadZone.style.display = 'block';
    });

    // Drag & drop
    uploadZone.addEventListener('dragover', e => { e.preventDefault(); uploadZone.classList.add('drag-over'); });
    uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('drag-over'));
    uploadZone.addEventListener('drop', e => {
        e.preventDefault(); uploadZone.classList.remove('drag-over');
        if (e.dataTransfer.files[0]) {
            imageInput.files = e.dataTransfer.files;
            imageInput.dispatchEvent(new Event('change'));
        }
    });
</script>

@endsection