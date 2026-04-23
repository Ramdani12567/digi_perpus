@extends('layouts.admin')

@section('title', 'Kelola Buku')

@section('content')

<style>
    .books-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 28px;
        gap: 16px;
        flex-wrap: wrap;
    }

    .page-heading {
        font-size: 22px;
        font-weight: 800;
        color: #111827;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    .page-sub {
        font-size: 13px;
        color: #9ca3af;
        margin-top: 4px;
        font-weight: 400;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #4f7fff;
        color: #fff;
        font-size: 13.5px;
        font-weight: 700;
        padding: 11px 20px;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.18s;
        box-shadow: 0 4px 14px rgba(79, 127, 255, 0.35);
        white-space: nowrap;
    }

    .btn-add:hover {
        background: #3b6fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(79, 127, 255, 0.4);
    }

    .btn-add:active {
        transform: translateY(0);
    }

    .btn-add .btn-icon {
        width: 22px;
        height: 22px;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
    }

    /* Table card */
    .table-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0, 0, 0, 0.06);
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04), 0 4px 24px rgba(0, 0, 0, 0.03);
    }

    /* Toolbar */
    .table-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #f3f4f6;
        gap: 12px;
        flex-wrap: wrap;
    }

    .toolbar-left {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .result-count {
        font-size: 12.5px;
        color: #6b7280;
        font-weight: 500;
    }

    .result-count strong {
        color: #111827;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 13px;
        color: #6b7280;
        min-width: 220px;
    }

    .search-box i {
        opacity: .5;
        font-size: 12px;
    }

    .search-box input {
        background: transparent;
        border: none;
        outline: none;
        font-size: 13px;
        color: #111827;
        width: 100%;
        font-family: inherit;
    }

    /* Table */
    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead tr {
        background: #fafafa;
        border-bottom: 1px solid #f0f0f0;
    }

    th {
        padding: 12px 20px;
        font-size: 10.5px;
        font-weight: 700;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        white-space: nowrap;
    }

    tbody tr {
        border-bottom: 1px solid #f9fafb;
        transition: background 0.12s;
    }

    tbody tr:last-child {
        border-bottom: none;
    }

    tbody tr:hover {
        background: #fafbff;
    }

    td {
        padding: 14px 20px;
        vertical-align: middle;
    }

    /* Cover */
    .book-cover {
        width: 44px;
        height: 60px;
        border-radius: 8px;
        overflow: hidden;
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        flex-shrink: 0;
        box-shadow: 2px 3px 8px rgba(0, 0, 0, 0.08);
    }

    .book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* Book info */
    .book-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #111827;
        line-height: 1.3;
        margin-bottom: 2px;
    }

    .book-author {
        font-size: 11.5px;
        color: #9ca3af;
        font-style: italic;
        margin-bottom: 4px;
    }

    .book-code {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 10px;
        font-weight: 700;
        color: #4f7fff;
        background: rgba(79, 127, 255, 0.08);
        padding: 2px 7px;
        border-radius: 5px;
        letter-spacing: 0.05em;
    }

    /* Category badge */
    .cat-badge {
        display: inline-block;
        background: #f3f4f6;
        color: #374151;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 7px;
        border: 1px solid #e5e7eb;
    }

    /* Price */
    .price-text {
        font-size: 13px;
        font-weight: 700;
        color: #111827;
    }

    .price-na {
        font-size: 12px;
        color: #d1d5db;
        font-style: italic;
    }

    /* Stock */
    .stock-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .stock-num {
        font-size: 15px;
        font-weight: 800;
        color: #111827;
        line-height: 1;
    }

    .stock-label {
        font-size: 9px;
        color: #d1d5db;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        margin-top: 1px;
    }

    /* Status badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 10.5px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        white-space: nowrap;
    }

    .status-badge::before {
        content: '';
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .status-tersedia {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }

    .status-habis {
        background: #fff1f2;
        color: #e11d48;
        border: 1px solid #fecdd3;
    }

    .status-dipinjam {
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fde68a;
    }

    .status-default {
        background: #f3f4f6;
        color: #6b7280;
        border: 1px solid #e5e7eb;
    }

    /* Action buttons */
    .action-group {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 4px;
    }

    .btn-action {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
    }

    .btn-edit {
        color: #4f7fff;
        background: rgba(79, 127, 255, 0.08);
    }

    .btn-edit:hover {
        background: rgba(79, 127, 255, 0.16);
    }

    .btn-delete {
        color: #e11d48;
        background: rgba(225, 29, 72, 0.07);
    }

    .btn-delete:hover {
        background: rgba(225, 29, 72, 0.14);
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 72px 24px;
        color: #9ca3af;
    }

    .empty-icon {
        width: 64px;
        height: 64px;
        background: #f3f4f6;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        font-size: 24px;
        color: #d1d5db;
    }

    .empty-title {
        font-size: 15px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 6px;
    }

    .empty-sub {
        font-size: 13px;
    }

    /* Pagination */
    .pagination-wrap {
        padding: 14px 20px;
        border-top: 1px solid #f3f4f6;
        display: flex;
        justify-content: flex-end;
    }
</style>

<div class="books-header">
    <div>
        <h2 class="page-heading">Koleksi Buku</h2>
        <p class="page-sub">Kelola dan pantau seluruh koleksi perpustakaan.</p>
    </div>
    <a href="{{ route('admin.books.create') }}" class="btn-add">
        <span class="btn-icon"><i class="fas fa-plus"></i></span>
        Tambah Buku
    </a>
</div>

<div class="table-card">
    <!-- Toolbar -->
    <div class="table-toolbar">
        <span class="result-count">
            Menampilkan <strong>{{ $books->count() }}</strong> buku
        </span>
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Cari judul atau pengarang…">
        </div>
    </div>

    <div class="overflow-x-auto">
        <table id="booksTable">
            <thead>
                <tr>
                    <th style="width:64px;">Sampul</th>
                    <th>Info Buku</th>
                    <th>Kategori</th>
                    <th>Harga Aset</th>
                    <th style="text-align:center;">Stok</th>
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody id="booksBody">
                @forelse($books as $book)
                @php
                $stok = $book->stok ?? 0;
                $rawStatus = $stok <= 0 ? 'habis' : strtolower($book->status ?? 'tersedia');
                    $statusMap = [
                    'tersedia' => ['class' => 'status-tersedia', 'label' => 'Tersedia'],
                    'habis' => ['class' => 'status-habis', 'label' => 'Habis'],
                    'dipinjam' => ['class' => 'status-dipinjam', 'label' => 'Dipinjam'],
                    ];
                    $st = $statusMap[$rawStatus] ?? ['class' => 'status-default', 'label' => ucfirst($rawStatus)];
                    @endphp
                    <tr>
                        {{-- Cover --}}
                        <td>
                            <div class="book-cover">
                                <img src="{{ $book->gambar_url }}"
                                    alt="{{ $book->judul }}"
                                    onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($book->judul) }}&background=EEF2FF&color=6366F1&size=128&bold=true';">
                            </div>
                        </td>

                        {{-- Info --}}
                        <td>
                            <div class="book-title">{{ $book->judul }}</div>
                            <div class="book-author">{{ $book->pengarang }}</div>
                            <span class="book-code"><i class="fas fa-hashtag" style="font-size:9px;"></i>{{ $book->kode_book }}</span>
                        </td>

                        {{-- Kategori --}}
                        <td>
                            <span class="cat-badge">{{ $book->kategori->nama_kategori ?? 'Umum' }}</span>
                        </td>

                        {{-- Harga --}}
                        <td>
                            @if($book->harga_buku)
                            <span class="price-text">Rp{{ number_format(floatval($book->harga_buku), 0, ',', '.') }}</span>
                            @else
                            <span class="price-na">N/A</span>
                            @endif
                        </td>
                        {{-- Stok --}}
                        <td style="text-align:center;">
                            <div class="stock-wrap">
                                <span class="stock-num">{{ $stok }}</span>
                                <span class="stock-label">Unit</span>
                            </div>
                        </td>

                        {{-- Status --}}
                        <td style="text-align:center;">
                            <span class="status-badge {{ $st['class'] }}">{{ $st['label'] }}</span>
                        </td>

                        {{-- Aksi --}}
                        <td>
                            <div class="action-group">
                                <a href="{{ route('admin.books.edit', $book) }}"
                                    class="btn-action btn-edit"
                                    title="Edit buku">
                                    <i class="fas fa-pencil"></i>
                                </a>
                                <form action="{{ route('admin.books.destroy', $book) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm('Hapus buku \'{{ addslashes($book->judul) }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn-action btn-delete"
                                        title="Hapus buku">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-icon"><i class="fas fa-book-open"></i></div>
                                <div class="empty-title">Belum ada buku</div>
                                <p class="empty-sub">Mulai tambahkan koleksi pertama perpustakaan Anda.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
            </tbody>
        </table>
    </div>

    @if($books instanceof \Illuminate\Pagination\LengthAwarePaginator && $books->hasPages())
    <div class="pagination-wrap">
        {{ $books->links() }}
    </div>
    @endif
</div>

<script>
    // Live search filter
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const q = this.value.toLowerCase();
            document.querySelectorAll('#booksBody tr').forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(q) ? '' : 'none';
            });
        });
    }
</script>

@endsection