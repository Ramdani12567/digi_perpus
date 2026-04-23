@extends('layouts.admin')

@section('title', 'Kelola Anggota')

@section('content')

<style>
    .members-header {
        display: flex; align-items: flex-start; justify-content: space-between;
        margin-bottom: 28px; gap: 16px; flex-wrap: wrap;
    }

    .page-heading { font-size: 22px; font-weight: 800; color: #111827; letter-spacing: -0.02em; line-height: 1.2; }
    .page-sub { font-size: 13px; color: #9ca3af; margin-top: 4px; }

    .btn-add {
        display: inline-flex; align-items: center; gap: 8px;
        background: #4f7fff; color: #fff;
        font-size: 13.5px; font-weight: 700;
        padding: 11px 20px; border-radius: 12px;
        text-decoration: none; transition: all 0.18s;
        box-shadow: 0 4px 14px rgba(79,127,255,0.35);
        white-space: nowrap;
    }
    .btn-add:hover { background: #3b6fff; transform: translateY(-1px); box-shadow: 0 6px 18px rgba(79,127,255,0.4); }
    .btn-add:active { transform: translateY(0); }
    .btn-add .btn-icon {
        width: 22px; height: 22px; border-radius: 6px;
        background: rgba(255,255,255,0.2);
        display: flex; align-items: center; justify-content: center; font-size: 11px;
    }

    /* Table card */
    .table-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.06);
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04), 0 4px 24px rgba(0,0,0,0.03);
    }

    /* Toolbar */
    .table-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        padding: 16px 20px; border-bottom: 1px solid #f3f4f6;
        gap: 12px; flex-wrap: wrap;
    }

    .result-count { font-size: 12.5px; color: #6b7280; font-weight: 500; }
    .result-count strong { color: #111827; }

    .search-box {
        display: flex; align-items: center; gap: 8px;
        background: #f9fafb; border: 1px solid #e5e7eb;
        border-radius: 10px; padding: 8px 14px;
        min-width: 220px;
    }
    .search-box i { opacity: .5; font-size: 12px; color: #6b7280; }
    .search-box input {
        background: transparent; border: none; outline: none;
        font-size: 13px; color: #111827; width: 100%; font-family: inherit;
    }

    /* Table */
    table { width: 100%; border-collapse: collapse; }

    thead tr { background: #fafafa; border-bottom: 1px solid #f0f0f0; }

    th {
        padding: 12px 20px;
        font-size: 10.5px; font-weight: 700;
        color: #9ca3af; text-transform: uppercase;
        letter-spacing: 0.08em; white-space: nowrap;
    }

    tbody tr { border-bottom: 1px solid #f9fafb; transition: background 0.12s; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: #fafbff; }

    td { padding: 14px 20px; vertical-align: middle; }

    /* Member info */
    .member-avatar {
        width: 38px; height: 38px; border-radius: 11px;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; font-weight: 800; color: #fff;
        flex-shrink: 0;
    }

    .member-name  { font-size: 13.5px; font-weight: 700; color: #111827; }
    .member-email { font-size: 11.5px; color: #9ca3af; margin-top: 1px; }

    /* NISN */
    .nisn-badge {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 12px; font-weight: 700;
        color: #374151; background: #f3f4f6;
        border: 1px solid #e5e7eb;
        padding: 5px 11px; border-radius: 8px;
        letter-spacing: 0.03em; font-variant-numeric: tabular-nums;
    }

    /* Status */
    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 10.5px; font-weight: 700;
        padding: 4px 10px; border-radius: 20px;
        text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap;
    }
    .status-badge::before {
        content: ''; width: 5px; height: 5px; border-radius: 50%;
        background: currentColor; flex-shrink: 0;
    }
    .status-aktif    { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
    .status-pending  { background: #f3f4f6; color: #6b7280; border: 1px solid #e5e7eb; }

    /* Action buttons */
    .action-group { display: flex; align-items: center; justify-content: flex-end; gap: 4px; }

    .btn-action {
        width: 34px; height: 34px; border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; border: none; cursor: pointer;
        transition: all 0.15s; text-decoration: none;
        background: transparent;
    }
    .btn-edit   { color: #4f7fff; background: rgba(79,127,255,0.08); }
    .btn-edit:hover   { background: rgba(79,127,255,0.16); }
    .btn-reset  { color: #0ea5e9; background: rgba(14,165,233,0.08); }
    .btn-reset:hover  { background: rgba(14,165,233,0.16); }
    .btn-delete { color: #e11d48; background: rgba(225,29,72,0.07); }
    .btn-delete:hover { background: rgba(225,29,72,0.14); }

    /* Tooltip */
    .btn-action { position: relative; }
    .btn-action[data-tip]:hover::after {
        content: attr(data-tip);
        position: absolute; bottom: calc(100% + 6px); left: 50%; transform: translateX(-50%);
        background: #111827; color: #fff;
        font-size: 10px; font-weight: 600; white-space: nowrap;
        padding: 4px 8px; border-radius: 6px;
        pointer-events: none;
    }

    /* Empty state */
    .empty-state { text-align: center; padding: 72px 24px; color: #9ca3af; }
    .empty-icon {
        width: 64px; height: 64px; background: #f3f4f6; border-radius: 18px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px; font-size: 24px; color: #d1d5db;
    }
    .empty-title { font-size: 15px; font-weight: 700; color: #374151; margin-bottom: 6px; }
    .empty-sub   { font-size: 13px; }

    /* Pagination */
    .pagination-wrap {
        padding: 14px 20px; border-top: 1px solid #f3f4f6;
        display: flex; justify-content: flex-end;
    }
</style>

<div class="members-header">
    <div>
        <h2 class="page-heading">Kelola Anggota</h2>
        <p class="page-sub">Manajemen akun siswa perpustakaan.</p>
    </div>
    <a href="{{ route('admin.members.create') }}" class="btn-add">
        <span class="btn-icon"><i class="fas fa-plus"></i></span>
        Tambah Siswa
    </a>
</div>

<div class="table-card">
    <!-- Toolbar -->
    <div class="table-toolbar">
        <span class="result-count">
            Menampilkan <strong>{{ $members->count() }}</strong> anggota
        </span>
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Cari nama atau NISN…">
        </div>
    </div>

    <div class="overflow-x-auto">
        <table id="membersTable">
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>NISN</th>
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody id="membersBody">
                @forelse($members as $member)
                @php
                    $name    = $member->user->name ?? '-';
                    $email   = $member->user->email ?? '';
                    $verified = $member->user->email_verified_at;
                    $colors  = ['#4f7fff','#8b5cf6','#f59e0b','#10b981','#f43f5e','#0ea5e9'];
                    $color   = $colors[$loop->index % count($colors)];
                    $initial = strtoupper(substr($name, 0, 2));
                @endphp
                <tr>
                    {{-- Anggota --}}
                    <td>
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div class="member-avatar" style="background:{{ $color }};">{{ $initial }}</div>
                            <div>
                                <div class="member-name">{{ $name }}</div>
                                @if($email)
                                <div class="member-email">{{ $email }}</div>
                                @endif
                            </div>
                        </div>
                    </td>

                    {{-- NISN --}}
                    <td>
                        <span class="nisn-badge">
                            <i class="fas fa-hashtag" style="font-size:9px; opacity:.5;"></i>
                            {{ $member->nisn ?? '—' }}
                        </span>
                    </td>

                    {{-- Status --}}
                    <td style="text-align:center;">
                        @if($verified)
                            <span class="status-badge status-aktif">Aktif</span>
                        @else
                            <span class="status-badge status-pending">Belum Verifikasi</span>
                        @endif
                    </td>

                    {{-- Aksi --}}
                    <td>
                        <div class="action-group">
                            {{-- Edit --}}
                            <a href="{{ route('admin.members.edit', $member->id) }}"
                               class="btn-action btn-edit"
                               data-tip="Edit anggota">
                                <i class="fas fa-pencil"></i>
                            </a>

                            {{-- Reset Password --}}
                            <form action="{{ route('admin.members.reset', $member->user->id) }}"
                                  method="POST" class="inline"
                                  onsubmit="return confirm('Reset password {{ addslashes($name) }} ke 123456?')">
                                @csrf
                                <button type="submit"
                                        class="btn-action btn-reset"
                                        data-tip="Reset password">
                                    <i class="fas fa-key"></i>
                                </button>
                            </form>

                            {{-- Hapus --}}
                            <form action="{{ route('admin.members.destroy', $member->id) }}"
                                  method="POST" class="inline"
                                  onsubmit="return confirm('Hapus anggota {{ addslashes($name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn-action btn-delete"
                                        data-tip="Hapus anggota">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fas fa-users"></i></div>
                            <div class="empty-title">Belum ada anggota</div>
                            <p class="empty-sub">Mulai tambahkan siswa ke sistem perpustakaan.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($members instanceof \Illuminate\Pagination\LengthAwarePaginator && $members->hasPages())
    <div class="pagination-wrap">
        {{ $members->links() }}
    </div>
    @endif
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.toLowerCase();
            document.querySelectorAll('#membersBody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    }
</script>

@endsection