@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Riwayat Peminjaman</h2>
        <p class="text-muted small mb-0">
            Semua aktivitas pinjam buku kamu tercatat di sini
        </p>
    </div>
</div>

{{-- STATISTIK --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body text-center py-3">
                <div style="font-size: 1.8rem;">📚</div>
                <div class="fw-bold fs-4">{{ $loans->total() }}</div>
                <div class="text-muted small">Total Pinjaman</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body text-center py-3">
                <div style="font-size: 1.8rem;">⏳</div>
                <div class="fw-bold fs-4 text-warning">
                    {{ $loans->where('status', 'pending')->count() }}
                </div>
                <div class="text-muted small">Menunggu</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body text-center py-3">
                <div style="font-size: 1.8rem;">📖</div>
                <div class="fw-bold fs-4 text-primary">
                    {{ $loans->where('status', 'dipinjam')->count() }}
                </div>
                <div class="text-muted small">Sedang Dipinjam</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body text-center py-3">
                <div style="font-size: 1.8rem;">✅</div>
                <div class="fw-bold fs-4 text-success">
                    {{ $loans->where('status', 'kembali')->count() }}
                </div>
                <div class="text-muted small">Dikembalikan</div>
            </div>
        </div>
    </div>

</div>

{{-- FILTER --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="text-muted small fw-semibold me-1">Filter:</span>

            <a href="{{ route('siswa.riwayat') }}"
               class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">
                Semua
            </a>

            <a href="{{ route('siswa.riwayat', ['status' => 'pending']) }}"
               class="btn btn-sm {{ request('status') == 'pending' ? 'btn-warning text-dark' : 'btn-outline-secondary' }}">
                Pending
            </a>

            <a href="{{ route('siswa.riwayat', ['status' => 'dipinjam']) }}"
               class="btn btn-sm {{ request('status') == 'dipinjam' ? 'btn-primary' : 'btn-outline-secondary' }}">
                Dipinjam
            </a>

            <a href="{{ route('siswa.riwayat', ['status' => 'kembali']) }}"
               class="btn btn-sm {{ request('status') == 'kembali' ? 'btn-success' : 'btn-outline-secondary' }}">
                Dikembalikan
            </a>

            <a href="{{ route('siswa.riwayat', ['status' => 'ditolak']) }}"
               class="btn btn-sm {{ request('status') == 'ditolak' ? 'btn-danger' : 'btn-outline-secondary' }}">
                Ditolak
            </a>
        </div>
    </div>
</div>

{{-- TABEL --}}
<div class="card">
    <div class="card-body p-0">

        @if($loans->isEmpty())

            <div class="text-center py-5">
                <div style="font-size: 3.5rem;">📭</div>
                <h5 class="fw-semibold mt-3 mb-1">Belum Ada Riwayat</h5>
                <p class="text-muted small">
                    Kamu belum pernah meminjam buku
                </p>

                <a href="{{ route('siswa.buku.index') }}"
                   class="btn btn-primary btn-sm mt-2">
                    Jelajah Buku
                </a>
            </div>

        @else

            <div class="table-responsive">
                <table class="table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Deadline</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Kondisi</th>
                            <th>Denda</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($loans as $index => $loan)
                        <tr>

                            <td>
                                {{ $loans->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $loan->book->judul ?? '-' }}
                                </div>
                                <small class="text-muted">
                                    {{ $loan->book->penulis ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $loan->tanggal_pinjam
                                    ? \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $loan->deadline
                                    ? \Carbon\Carbon::parse($loan->deadline)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $loan->tanggal_kembali
                                    ? \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if($loan->status == 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>

                                @elseif($loan->status == 'dipinjam')
                                    <span class="badge bg-primary">Dipinjam</span>

                                @elseif($loan->status == 'kembali')
                                    <span class="badge bg-success">Dikembalikan</span>

                                @elseif($loan->status == 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>

                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($loan->status) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ ucfirst(str_replace('_', ' ', $loan->kondisi_buku ?? '-')) }}
                            </td>

                            <td>
                                @if($loan->total_denda > 0)
                                    <span class="text-danger fw-bold">
                                        Rp {{ number_format($loan->total_denda, 0, ',', '.') }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            @if($loans->hasPages())
                <div class="p-3">
                    {{ $loans->links() }}
                </div>
            @endif

        @endif

    </div>
</div>

@endsection