@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Form Peminjaman Buku</h2>
        <p class="text-muted mb-0">
            Silakan konfirmasi data peminjaman buku sebelum mengajukan.
        </p>
    </div>

    <div class="row g-4">

        {{-- DETAIL BUKU --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    {{-- COVER --}}
                    @if($book->cover)
                        <img
                            src="{{ asset('storage/' . $book->cover) }}"
                            alt="{{ $book->judul }}"
                            class="img-fluid rounded mb-3"
                            style="width: 100%; height: 300px; object-fit: cover;"
                        >
                    @else
                        <div
                            class="bg-light rounded d-flex align-items-center justify-content-center mb-3"
                            style="height: 300px;"
                        >
                            <span class="text-muted">
                                Tidak Ada Cover
                            </span>
                        </div>
                    @endif

                    <span class="badge bg-info text-dark mb-2">
                        {{ $book->genre ?? 'Umum' }}
                    </span>

                    <h4 class="fw-bold">
                        {{ $book->judul }}
                    </h4>

                    <p class="text-muted mb-2">
                        Penulis: {{ $book->penulis }}
                    </p>

                    <p class="mb-0">
                        <span class="badge bg-success">
                            Stok Tersedia: {{ $book->stok }}
                        </span>
                    </p>

                </div>
            </div>
        </div>

        {{-- FORM --}}
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <form action="{{ route('siswa.pinjam.store', $book->id) }}" method="POST">
                        @csrf

                        {{-- NAMA --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Peminjam
                            </label>
                            <input
                                type="text"
                                class="form-control"
                                value="{{ auth()->user()->name }}"
                                readonly
                            >
                        </div>

                        {{-- EMAIL --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Email
                            </label>
                            <input
                                type="email"
                                class="form-control"
                                value="{{ auth()->user()->email }}"
                                readonly
                            >
                        </div>

                        {{-- TANGGAL PINJAM --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Tanggal Pinjam
                            </label>
                            <input
                                type="text"
                                class="form-control"
                                value="{{ now()->format('d M Y') }}"
                                readonly
                            >
                        </div>

                        {{-- DEADLINE --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Deadline Pengembalian
                            </label>
                            <input
                                type="text"
                                class="form-control"
                                value="{{ now()->addDays(7)->format('d M Y') }}"
                                readonly
                            >
                            <small class="text-muted">
                                Maksimal peminjaman adalah 7 hari.
                            </small>
                        </div>

                        {{-- BUTTON --}}
                        <div class="d-flex gap-2">
                            <a
                                href="{{ route('siswa.buku.index') }}"
                                class="btn btn-outline-secondary w-50"
                            >
                                Kembali
                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary w-50"
                            >
                                Ajukan Peminjaman
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection