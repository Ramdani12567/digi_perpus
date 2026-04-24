@extends('layouts.app')

@section('content')

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">
            Halo, {{ Auth::user()->name }}! 👋
        </h2>
        <p class="text-muted">
            Selamat datang di Perpustakaan DEPPRIDE.
            Mau baca apa hari ini?
        </p>
    </div>
</div>


{{-- NOTIFIKASI PENGEMBALIAN --}}
@if($notifications->count())

<div class="alert alert-warning border-0 shadow-sm mb-4">
    <h5 class="fw-bold mb-3">
        🔔 Notifikasi Pengembalian Buku
    </h5>

    @foreach($notifications as $loan)

        @php
            $returnDate = \Carbon\Carbon::parse($loan->tanggal_kembali);
            $daysLeft = now()->diffInDays($returnDate, false);
        @endphp

        <div class="mb-3">
            <strong>{{ $loan->book->judul }}</strong>
            <br>

            @if($daysLeft > 0)
                Harus dikembalikan dalam
                <strong>{{ $daysLeft }} hari lagi</strong>

            @elseif($daysLeft == 0)
                <span class="text-danger fw-bold">
                    Harus dikembalikan hari ini!
                </span>

            @else
                <span class="text-danger fw-bold">
                    Sudah melewati batas pengembalian!
                </span>
            @endif
        </div>

        @if(!$loop->last)
            <hr>
        @endif

    @endforeach
</div>

@endif


<div class="row mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <small class="text-white-50">
                            Pinjaman Aktif
                        </small>
                        <h2 class="fw-bold mb-0">
                            {{ $pinjaman_aktif }}
                        </h2>
                    </div>

                    <i class="fas fa-book-reader fa-3x text-white-50"></i>
                </div>

                <a
                    href="{{ route('siswa.riwayat') }}"
                    class="text-white-50 small text-decoration-none mt-3 d-block"
                >
                    Lihat detail
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>


    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-danger text-white">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <small class="text-white-50">
                            Total Denda
                        </small>

                        <h2 class="fw-bold mb-0">
                            Rp {{ number_format($total_denda) }}
                        </h2>
                    </div>

                    <i class="fas fa-hand-holding-usd fa-3x text-white-50"></i>
                </div>

                <p class="small text-white-50 mt-3 mb-0">
                    Segera lunasi di pustakawan
                </p>
            </div>
        </div>
    </div>


    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-body p-4 text-center">
                <i class="fas fa-heart text-danger fa-2x mb-2"></i>

                <h5 class="fw-bold">
                    Wishlist
                </h5>

                <p class="text-muted small">
                    Cek buku impianmu di sini.
                </p>

                <a
                    href="{{ route('siswa.wishlist.index') }}"
                    class="btn btn-sm btn-outline-danger px-4 rounded-pill"
                >
                    Buka Wishlist
                </a>
            </div>
        </div>
    </div>

</div>


<div class="card border-0 shadow-sm">
    <div class="card-body">

        <h5 class="fw-bold mb-3">
            Aktivitas Terakhir
        </h5>

        <div class="list-group list-group-flush">

            @forelse($riwayat as $log)

            <div class="list-group-item px-0">
                <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1 fw-bold">
                        {{ $log->book->judul }}
                    </h6>

                    <small class="text-muted">
                        {{ \Carbon\Carbon::parse($log->updated_at)->diffForHumans() }}
                    </small>
                </div>

                <small class="badge bg-{{ $log->status == 'kembali' ? 'success' : 'warning text-dark' }}">
                    {{ ucfirst($log->status) }}
                </small>
            </div>

            @empty

            <p class="text-center text-muted py-3">
                Belum ada aktivitas.
            </p>

            @endforelse

        </div>
    </div>
</div>

@endsection