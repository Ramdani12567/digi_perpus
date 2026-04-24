{{-- resources/views/siswa/wishlist/index.blade.php --}}

@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">❤️ Wishlist Saya</h2>
        <p class="text-muted small mb-0">
            Buku-buku yang ingin kamu baca
        </p>
    </div>

    <a
        href="{{ route('siswa.buku.index') }}"
        class="btn btn-outline-primary btn-sm rounded-pill px-4"
    >
        <i class="fas fa-search me-1"></i>
        Cari Buku
    </a>
</div>

{{-- FLASH MESSAGE --}}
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


@if($wishlists->isEmpty())

    {{-- EMPTY STATE --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="fas fa-heart-broken fa-3x text-muted mb-3"></i>

            <h5 class="fw-bold">
                Wishlist masih kosong
            </h5>

            <p class="text-muted">
                Temukan buku favoritmu dan tambahkan ke wishlist!
            </p>

            <a
                href="{{ route('siswa.buku.index') }}"
                class="btn btn-primary px-4 rounded-pill"
            >
                Jelajahi Koleksi Buku
            </a>
        </div>
    </div>

@else

    {{-- SUMMARY --}}
    <div class="alert alert-light border mb-4 d-flex align-items-center gap-3">
        <i class="fas fa-info-circle text-primary"></i>

        <span class="small">
            Kamu punya
            <strong>{{ $wishlists->count() }} buku</strong>
            di wishlist.

            <strong>
                {{ $wishlists->filter(fn($w) => $w->book->stok > 0)->count() }}
                buku
            </strong>
            tersedia untuk dipinjam.
        </span>
    </div>

    <div class="row">
        @foreach($wishlists as $wishlist)

        @php
            $book = $wishlist->book;

            $isBorrowed = \App\Models\Loan::where('user_id', Auth::id())
                ->where('book_id', $book->id)
                ->whereIn('status', ['pending', 'dipinjam'])
                ->exists();
        @endphp

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100 position-relative">

                {{-- STATUS --}}
                <div
                    class="position-absolute top-0 end-0 m-2"
                    style="z-index: 10;"
                >
                    @if($book->stok > 0)
                        <span class="badge bg-success">
                            ✓ Tersedia
                        </span>
                    @else
                        <span class="badge bg-danger">
                            Habis
                        </span>
                    @endif
                </div>

                {{-- COVER --}}
                <img
                    src="{{ $book->gambar_url }}"
                    alt="{{ $book->judul }}"
                    class="card-img-top"
                    style="height: 200px; object-fit: cover;"
                    onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($book->judul) }}&background=EEF2FF&color=6366F1&size=256&bold=true';"
                >

                <div class="card-body d-flex flex-column">

                    <span class="badge bg-info text-dark mb-2 align-self-start">
                        {{ $book->genre ?? 'Umum' }}
                    </span>

                    <h6 class="fw-bold mb-1">
                        {{ $book->judul }}
                    </h6>

                    <p class="text-muted small mb-1">
                        {{ $book->pengarang ?? $book->penulis }}
                    </p>

                    <p class="text-muted small mb-3">
                        <i class="fas fa-layer-group me-1"></i>
                        Stok: {{ $book->stok }}
                    </p>

                    <div class="mt-auto d-grid gap-2">

                        {{-- PINJAM --}}
                        @if($isBorrowed)

                            <button class="btn btn-secondary btn-sm" disabled>
                                Sudah Dipinjam / Diajukan
                            </button>

                        @elseif($book->stok > 0)

                            <a
                                href="{{ route('siswa.loan.create', $book->id) }}"
                                class="btn btn-primary btn-sm"
                            >
                                <i class="fas fa-book-reader me-1"></i>
                                Pinjam Sekarang
                            </a>

                        @else

                            <button class="btn btn-outline-secondary btn-sm" disabled>
                                Stok Habis
                            </button>

                        @endif

                        {{-- HAPUS WISHLIST --}}
                        <form
                            action="{{ route('siswa.wishlist.destroy', $wishlist->id) }}"
                            method="POST"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-outline-danger btn-sm w-100"
                                onclick="return confirm('Hapus buku ini dari wishlist?')"
                            >
                                <i class="fas fa-trash-alt me-1"></i>
                                Hapus dari Wishlist
                            </button>
                        </form>

                    </div>
                </div>

                {{-- FOOTER --}}
                <div class="card-footer bg-transparent border-0">
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        Ditambahkan
                        {{ \Carbon\Carbon::parse($wishlist->created_at)->diffForHumans() }}
                    </small>
                </div>

            </div>
        </div>

        @endforeach
    </div>

@endif

@endsection