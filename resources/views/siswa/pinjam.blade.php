@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">Koleksi Buku Perpustakaan</h2>

<div class="row">
    @foreach($books as $book)
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex flex-column">

                {{-- COVER BUKU --}}
                @if($book->cover)
                    <img
                        src="{{ asset('storage/' . $book->cover) }}"
                        alt="{{ $book->judul }}"
                        class="img-fluid rounded mb-3"
                        style="height: 220px; width: 100%; object-fit: cover;"
                    >
                @else
                    <div
                        class="bg-light rounded mb-3 d-flex align-items-center justify-content-center"
                        style="height: 220px;"
                    >
                        <span class="text-muted">
                            Tidak Ada Cover
                        </span>
                    </div>
                @endif

                {{-- BADGE --}}
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge bg-info text-dark">
                        {{ $book->genre ?? 'Umum' }}
                    </span>

                    <span class="badge bg-{{ $book->stok > 0 ? 'success' : 'danger' }}">
                        Stok: {{ $book->stok }}
                    </span>
                </div>

                {{-- TITLE --}}
                <h5 class="fw-bold mb-1">
                    {{ $book->judul }}
                </h5>

                <p class="text-muted small mb-3">
                    Penulis: {{ $book->penulis }}
                </p>

                {{-- CEK STATUS PINJAM --}}
                @php
                    $isBorrowed = \App\Models\Loan::where('user_id', Auth::id())
                        ->where('book_id', $book->id)
                        ->whereIn('status', ['pending', 'dipinjam'])
                        ->exists();
                @endphp

                {{-- BUTTON AREA --}}
                <div class="mt-auto pt-3 border-top d-grid gap-2">

                    {{-- SUDAH DIPINJAM / PENDING --}}
                    @if($isBorrowed)
                        <button class="btn btn-secondary btn-sm" disabled>
                            Sudah Dipinjam / Diajukan
                        </button>

                    {{-- ADA STOK --}}
                    @elseif($book->stok > 0)
                        <a
                            href="{{ route('siswa.loan.create', $book->id) }}"
                            class="btn btn-primary btn-sm w-100"
                        >
                            Ajukan Pinjam
                        </a>

                    {{-- STOK HABIS --}}
                    @else
                        <button class="btn btn-outline-secondary btn-sm" disabled>
                            Buku Tidak Tersedia
                        </button>
                    @endif

                    {{-- WISHLIST --}}
                    <form action="{{ route('siswa.wishlist.store', $book->id) }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="btn btn-outline-danger btn-sm w-100"
                        >
                            ❤️ Tambah Wishlist
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection