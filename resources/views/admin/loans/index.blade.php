@extends('layouts.admin')

@section('title', 'Manajemen Transaksi')

@section('content')

<style>
    .loan-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }

    .page-heading {
        font-size: 22px;
        font-weight: 800;
        color: #111827;
        line-height: 1.2;
        letter-spacing: -0.02em;
    }

    .page-sub {
        font-size: 13px;
        color: #9ca3af;
        margin-top: 4px;
    }

    .btn-export {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #16a34a;
        color: white;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        padding: 11px 18px;
        border-radius: 12px;
        transition: 0.2s;
        box-shadow: 0 4px 14px rgba(22, 163, 74, 0.25);
    }

    .btn-export:hover {
        background: #15803d;
    }

    .table-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.06);
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04),
                    0 4px 24px rgba(0,0,0,0.03);
    }

    .table-toolbar {
        padding: 18px 20px;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .result-count {
        font-size: 13px;
        color: #6b7280;
    }

    .result-count strong {
        color: #111827;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead tr {
        background: #fafafa;
        border-bottom: 1px solid #f0f0f0;
    }

    th {
        padding: 14px 20px;
        font-size: 11px;
        font-weight: 700;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        white-space: nowrap;
    }

    td {
        padding: 16px 20px;
        vertical-align: middle;
    }

    tbody tr {
        border-bottom: 1px solid #f9fafb;
        transition: 0.15s;
    }

    tbody tr:hover {
        background: #fafbff;
    }

    .user-name {
        font-size: 14px;
        font-weight: 700;
        color: #111827;
    }

    .user-sub {
        font-size: 12px;
        color: #9ca3af;
        margin-top: 2px;
    }

    .book-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #111827;
    }

    .genre-badge {
        display: inline-block;
        margin-top: 6px;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        background: #eef4ff;
        color: #4f7fff;
    }

    .date-item {
        font-size: 12px;
        margin-bottom: 4px;
        color: #374151;
    }

    .date-danger {
        color: #dc2626;
        font-weight: 600;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-badge::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-pending {
        background: #eff6ff;
        color: #2563eb;
    }

    .status-dipinjam {
        background: #fef3c7;
        color: #d97706;
    }

    .status-ditolak {
        background: #ffe4e6;
        color: #e11d48;
    }

    .status-kembali {
        background: #ecfdf5;
        color: #16a34a;
    }

    .action-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-action {
        border: none;
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.15s;
    }

    .btn-approve {
        background: #dcfce7;
        color: #15803d;
    }

    .btn-reject {
        background: #ffe4e6;
        color: #be123c;
    }

    .btn-return {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .btn-action:hover {
        opacity: 0.9;
    }

    .empty-state {
        text-align: center;
        padding: 70px 20px;
        color: #9ca3af;
    }

    .empty-state i {
        font-size: 42px;
        margin-bottom: 12px;
        display: block;
        color: #d1d5db;
    }

    select {
        border-radius: 10px;
        border: 1px solid #d1d5db;
        padding: 8px 10px;
        font-size: 12px;
    }
</style>

<div class="loan-header">
    <div>
        <h2 class="page-heading">Manajemen Transaksi</h2>
        <p class="page-sub">
            Kelola persetujuan, penolakan, dan pengembalian buku siswa.
        </p>
    </div>

    <a href="{{ route('admin.export') }}" class="btn-export">
        <i class="fas fa-file-excel"></i>
        Export Laporan
    </a>
</div>

<div class="table-card">
    <div class="table-toolbar">
        <div class="result-count">
            Menampilkan <strong>{{ $loans->count() }}</strong> transaksi
        </div>
    </div>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($loans as $loan)
                <tr>

                    {{-- PEMINJAM --}}
                    <td>
                        <div class="user-name">
                            {{ $loan->user->name }}
                        </div>
                        <div class="user-sub">
                            NISN: {{ $loan->user->member->nisn ?? '-' }}
                        </div>
                    </td>

                    {{-- BUKU --}}
                    <td>
                        <div class="book-title">
                            {{ $loan->book->judul }}
                        </div>

                        <span class="genre-badge">
                            {{ $loan->book->genre ?? 'Umum' }}
                        </span>
                    </td>

                    {{-- TANGGAL --}}
                    <td>
                        <div class="date-item">
                            Pinjam:
                            {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}
                        </div>

                        <div class="date-item date-danger">
                            Deadline:
                            {{ \Carbon\Carbon::parse($loan->deadline)->format('d M Y') }}
                        </div>
                    </td>

                    {{-- STATUS --}}
                    <td>
                        @if($loan->status == 'pending')
                            <span class="status-badge status-pending">
                                Menunggu Approval
                            </span>

                        @elseif($loan->status == 'dipinjam')
                            <span class="status-badge status-dipinjam">
                                Sedang Dipinjam
                            </span>

                        @elseif($loan->status == 'ditolak')
                            <span class="status-badge status-ditolak">
                                Ditolak
                            </span>

                        @else
                            <span class="status-badge status-kembali">
                                Selesai
                            </span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td>
                        <div class="action-group">

                            {{-- APPROVE / REJECT --}}
                            @if($loan->status == 'pending')

                                <form action="{{ route('admin.transaksi.approve', $loan->id) }}"
                                      method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="btn-action btn-approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>

                                <form action="{{ route('admin.transaksi.reject', $loan->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Tolak transaksi ini?')">
                                    @csrf
                                    <button type="submit"
                                            class="btn-action btn-reject">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>

                            {{-- PENGEMBALIAN + PILIH KONDISI --}}
                            @elseif($loan->status == 'dipinjam')

                                <form action="{{ route('admin.transaksi.kembali', $loan->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Proses pengembalian buku ini?')"
                                      style="display:flex; gap:8px; align-items:center;">
                                    @csrf
                                    @method('PATCH')

                                    <select name="kondisi_buku" required>
                                        <option value="">Pilih Kondisi</option>
                                        <option value="baik">Baik</option>
                                        <option value="rusak_ringan">Rusak Ringan</option>
                                        <option value="rusak_berat">Rusak Berat</option>
                                        <option value="hilang">Hilang</option>
                                    </select>

                                    <button type="submit"
                                            class="btn-action btn-return">
                                        <i class="fas fa-rotate-left"></i>
                                        Kembalikan
                                    </button>
                                </form>

                            {{-- SELESAI --}}
                            @else
                                <span style="font-size:12px; color:#9ca3af;">
                                    No Action
                                </span>
                            @endif

                        </div>
                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="fas fa-folder-open"></i>
                            Belum ada transaksi peminjaman.
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection