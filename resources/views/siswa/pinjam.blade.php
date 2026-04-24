{{-- resources/views/siswa/pinjam.blade.php --}}

@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">Koleksi Buku Perpustakaan</h2>

{{-- FLASH MESSAGES --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    @foreach($books as $book)

    @php
        $isBorrowed = \App\Models\Loan::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'dipinjam'])
            ->exists();

        $isWishlisted = in_array($book->id, $wishlistedIds);
    @endphp

    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm h-100">

            <div class="card-body d-flex flex-column">

                {{-- COVER BUKU --}}
                <img
                    src="{{ $book->gambar_url }}"
                    alt="{{ $book->judul }}"
                    class="img-fluid rounded mb-3"
                    style="height: 220px; width: 100%; object-fit: cover;"
                    onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($book->judul) }}&background=EEF2FF&color=6366F1&size=256&bold=true';"
                >

                {{-- BADGE --}}
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge bg-info text-dark">
                        {{ $book->genre ?? 'Umum' }}
                    </span>

                    <span class="badge bg-{{ $book->stok > 0 ? 'success' : 'danger' }}">
                        Stok: {{ $book->stok }}
                    </span>
                </div>

                {{-- JUDUL --}}
                <h5 class="fw-bold mb-1">
                    {{ $book->judul }}
                </h5>

                <p class="text-muted small mb-3">
                    Penulis: {{ $book->pengarang ?? $book->penulis }}
                </p>

                {{-- BUTTON AREA --}}
                <div class="mt-auto pt-3 border-top d-grid gap-2">

                    {{-- TOMBOL PINJAM --}}
                    @if($isBorrowed)

                        <button class="btn btn-secondary btn-sm" disabled>
                            Sudah Dipinjam / Diajukan
                        </button>

                    @elseif($book->stok > 0)

                        <a
                            href="{{ route('siswa.loan.create', $book->id) }}"
                            class="btn btn-primary btn-sm w-100"
                        >
                            Ajukan Pinjam
                        </a>

                    @else

                        <button class="btn btn-outline-secondary btn-sm" disabled>
                            Buku Tidak Tersedia
                        </button>

                    @endif

                    {{-- WISHLIST --}}
                    <form
                        action="{{ route('siswa.wishlist.store', $book->id) }}"
                        method="POST"
                    >
                        @csrf

                        @if($isWishlisted)

                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                ❤️ Di Wishlist (Hapus)
                            </button>

                        @else

                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                🤍 Tambah Wishlist
                            </button>

                        @endif
                    </form>

                </div>

            </div>
        </div>
    </div>

    @endforeach
</div>
@endsection