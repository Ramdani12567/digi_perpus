@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<style>
    /* ── Stat Cards ── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 24px;
    }

    @media (max-width: 1024px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 600px)  { .stats-grid { grid-template-columns: 1fr; } }

    .stat-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.06);
        padding: 22px 22px 18px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        position: relative;
        overflow: hidden;
        transition: transform 0.18s, box-shadow 0.18s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 24px rgba(0,0,0,0.07);
    }

    .stat-card::before {
        content: '';
        position: absolute; inset: 0;
        background: var(--card-grad);
        opacity: 0.045;
        pointer-events: none;
    }

    .stat-icon-wrap {
        width: 44px; height: 44px;
        border-radius: 13px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
        background: var(--icon-bg);
        color: var(--icon-color);
        margin-bottom: 16px;
        position: relative; z-index: 1;
    }

    .stat-label {
        font-size: 10.5px; font-weight: 700;
        color: #9ca3af; text-transform: uppercase;
        letter-spacing: 0.1em; margin-bottom: 6px;
        position: relative; z-index: 1;
    }

    .stat-value {
        font-size: 26px; font-weight: 800;
        color: #111827; letter-spacing: -0.03em;
        line-height: 1; margin-bottom: 10px;
        position: relative; z-index: 1;
    }

    .stat-value small {
        font-size: 13px; font-weight: 600; color: #9ca3af; letter-spacing: 0;
    }

    .stat-footer {
        display: flex; align-items: center; gap: 5px;
        font-size: 11.5px; font-weight: 600;
        color: #9ca3af;
        position: relative; z-index: 1;
        padding-top: 10px;
        border-top: 1px solid #f3f4f6;
    }

    .stat-footer .trend-up   { color: #16a34a; }
    .stat-footer .trend-down { color: #e11d48; }

    .stat-bg-icon {
        position: absolute;
        right: -6px; bottom: -8px;
        font-size: 72px;
        color: var(--icon-color);
        opacity: 0.06;
        pointer-events: none;
    }

    /* Blue */
    .stat-blue { --card-grad: #3b82f6; --icon-bg: rgba(59,130,246,0.1); --icon-color: #3b82f6; }
    /* Amber */
    .stat-amber { --card-grad: #f59e0b; --icon-bg: rgba(245,158,11,0.1); --icon-color: #d97706; }
    /* Violet */
    .stat-violet { --card-grad: #8b5cf6; --icon-bg: rgba(139,92,246,0.1); --icon-color: #8b5cf6; }
    /* Rose */
    .stat-rose { --card-grad: #f43f5e; --icon-bg: rgba(244,63,94,0.1); --icon-color: #f43f5e; }

    /* ── Bottom grid ── */
    .bottom-grid {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 20px;
        align-items: start;
    }

    @media (max-width: 900px) { .bottom-grid { grid-template-columns: 1fr; } }

    /* ── Panel card ── */
    .panel-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.06);
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .panel-header {
        padding: 18px 22px;
        border-bottom: 1px solid #f3f4f6;
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
    }

    .panel-header-left { display: flex; align-items: center; gap: 10px; }

    .panel-header-icon {
        width: 34px; height: 34px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; flex-shrink: 0;
    }

    .panel-title { font-size: 14px; font-weight: 800; color: #111827; }
    .panel-sub   { font-size: 11.5px; color: #9ca3af; margin-top: 1px; }

    .panel-body { padding: 20px 22px; }

    /* Chart */
    .chart-wrap { height: 260px; position: relative; }

    /* Quick stats row inside chart card */
    .chart-meta {
        display: grid; grid-template-columns: repeat(3, 1fr);
        gap: 12px; margin-top: 18px;
    }

    .chart-meta-item {
        background: #f9fafb; border-radius: 10px;
        padding: 12px 14px; border: 1px solid #f0f0f0;
        text-align: center;
    }

    .chart-meta-val { font-size: 17px; font-weight: 800; color: #111827; }
    .chart-meta-lbl { font-size: 10.5px; color: #9ca3af; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; margin-top: 2px; }

    /* Activity list */
    .activity-list { display: flex; flex-direction: column; }

    .activity-item {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f9fafb;
        transition: background 0.12s;
    }

    .activity-item:last-child { border-bottom: none; padding-bottom: 0; }
    .activity-item:first-child { padding-top: 0; }

    .activity-avatar {
        width: 36px; height: 36px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; flex-shrink: 0;
        color: #fff;
    }

    .activity-info { flex: 1; min-width: 0; }
    .activity-name { font-size: 13px; font-weight: 700; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .activity-desc { font-size: 11.5px; color: #9ca3af; margin-top: 1px; }

    .activity-time { font-size: 11px; color: #d1d5db; font-weight: 500; white-space: nowrap; flex-shrink: 0; }

    .activity-dot {
        width: 7px; height: 7px; border-radius: 50%;
        flex-shrink: 0;
    }

    .empty-activity {
        text-align: center; padding: 40px 16px; color: #9ca3af;
        font-size: 13px;
    }

    .empty-activity i { font-size: 28px; color: #e5e7eb; display: block; margin-bottom: 10px; }

    /* View all link */
    .panel-footer {
        padding: 12px 22px;
        border-top: 1px solid #f3f4f6;
        text-align: center;
    }

    .view-all-link {
        font-size: 12.5px; font-weight: 700; color: #4f7fff;
        text-decoration: none;
        transition: color 0.15s;
    }

    .view-all-link:hover { color: #3b6fff; }
</style>

{{-- Greeting --}}
<div style="margin-bottom:24px;">
    <h2 style="font-size:20px; font-weight:800; color:#111827; letter-spacing:-0.02em; margin:0 0 4px;">
        Selamat datang, {{ Auth::user()->name }} 👋
    </h2>
    <p style="font-size:13px; color:#9ca3af; margin:0;">Berikut ringkasan aktivitas perpustakaan hari ini.</p>
</div>

{{-- ── STAT CARDS ── --}}
<div class="stats-grid">

    <div class="stat-card stat-blue">
        <div class="stat-icon-wrap"><i class="fas fa-book-open"></i></div>
        <div class="stat-label">Total Buku</div>
        <div class="stat-value">{{ number_format($data['total_buku']) }}</div>
        <div class="stat-footer"><i class="fas fa-layer-group" style="font-size:10px;"></i> Koleksi terdaftar</div>
        <i class="fas fa-book-open stat-bg-icon"></i>
    </div>

    <div class="stat-card stat-amber">
        <div class="stat-icon-wrap"><i class="fas fa-arrow-right-arrow-left"></i></div>
        <div class="stat-label">Sedang Dipinjam</div>
        <div class="stat-value">{{ number_format($data['buku_dipinjam']) }}</div>
        <div class="stat-footer"><i class="fas fa-clock" style="font-size:10px;"></i> Transaksi aktif</div>
        <i class="fas fa-arrow-right-arrow-left stat-bg-icon"></i>
    </div>

    <div class="stat-card stat-violet">
        <div class="stat-icon-wrap"><i class="fas fa-users"></i></div>
        <div class="stat-label">Total Anggota</div>
        <div class="stat-value">{{ number_format($data['total_anggota']) }}</div>
        <div class="stat-footer"><i class="fas fa-id-card" style="font-size:10px;"></i> Member terdaftar</div>
        <i class="fas fa-users stat-bg-icon"></i>
    </div>

    <div class="stat-card stat-rose">
        <div class="stat-icon-wrap"><i class="fas fa-coins"></i></div>
        <div class="stat-label">Total Denda</div>
        <div class="stat-value" style="font-size:20px;">
            Rp<small style="font-size:20px; color:#111827; letter-spacing:-0.02em;"> {{ number_format($data['total_denda']) }}</small>
        </div>
        <div class="stat-footer"><i class="fas fa-receipt" style="font-size:10px;"></i> Akumulasi denda</div>
        <i class="fas fa-coins stat-bg-icon"></i>
    </div>

</div>

{{-- ── BOTTOM GRID ── --}}
<div class="bottom-grid">

    {{-- Chart --}}
    <div class="panel-card">
        <div class="panel-header">
            <div class="panel-header-left">
                <div class="panel-header-icon" style="background:rgba(59,130,246,0.1); color:#3b82f6;">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <div class="panel-title">Tren Peminjaman</div>
                    <div class="panel-sub">7 hari terakhir</div>
                </div>
            </div>
            <span style="font-size:11px; font-weight:600; color:#9ca3af; background:#f3f4f6; padding:5px 12px; border-radius:20px;">
                <i class="fas fa-calendar-alt" style="margin-right:5px; opacity:.6;"></i>Minggu ini
            </span>
        </div>

        <div class="panel-body">
            <div class="chart-wrap">
                <canvas id="loanChart"></canvas>
            </div>

            <div class="chart-meta">
                <div class="chart-meta-item">
                    <div class="chart-meta-val" id="metaTotal">—</div>
                    <div class="chart-meta-lbl">Total 7 Hari</div>
                </div>
                <div class="chart-meta-item">
                    <div class="chart-meta-val" id="metaAvg">—</div>
                    <div class="chart-meta-lbl">Rata-rata/Hari</div>
                </div>
                <div class="chart-meta-item">
                    <div class="chart-meta-val" id="metaPeak">—</div>
                    <div class="chart-meta-lbl">Puncak Harian</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Activity --}}
    <div class="panel-card">
        <div class="panel-header">
            <div class="panel-header-left">
                <div class="panel-header-icon" style="background:rgba(139,92,246,0.1); color:#8b5cf6;">
                    <i class="fas fa-bolt"></i>
                </div>
                <div>
                    <div class="panel-title">Aktivitas Terbaru</div>
                    <div class="panel-sub">Peminjaman & pengembalian</div>
                </div>
            </div>
        </div>

        <div class="panel-body" style="padding-top:4px; padding-bottom:4px;">
            <div class="activity-list">
                @forelse($data['aktivitas_terbaru'] ?? [] as $item)
                @php
                    $colors = ['#4f7fff','#8b5cf6','#f59e0b','#10b981','#f43f5e'];
                    $color  = $colors[$loop->index % count($colors)];
                    $initial = strtoupper(substr($item['nama'] ?? 'A', 0, 1));
                @endphp
                <div class="activity-item">
                    <div class="activity-avatar" style="background:{{ $color }};">{{ $initial }}</div>
                    <div class="activity-info">
                        <div class="activity-name">{{ $item['nama'] ?? '-' }}</div>
                        <div class="activity-desc">{{ $item['aksi'] ?? 'Meminjam buku' }}</div>
                    </div>
                    <div style="display:flex; flex-direction:column; align-items:flex-end; gap:6px;">
                        <span class="activity-time">{{ $item['waktu'] ?? '' }}</span>
                        <span class="activity-dot" style="background:{{ $color }};"></span>
                    </div>
                </div>
                @empty
                <div class="empty-activity">
                    <i class="fas fa-inbox"></i>
                    Belum ada aktivitas terbaru.
                </div>
                @endforelse
            </div>
        </div>

        <div class="panel-footer">
            <a href="{{ route('admin.transaksi.index') }}" class="view-all-link">
                Lihat semua transaksi <i class="fas fa-arrow-right" style="font-size:10px; margin-left:4px;"></i>
            </a>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = @json($chart_labels);
    const values = @json($chart_values);

    // Compute meta
    const total = values.reduce((a, b) => a + b, 0);
    const avg   = values.length ? (total / values.length).toFixed(1) : 0;
    const peak  = Math.max(...values);

    document.getElementById('metaTotal').textContent = total;
    document.getElementById('metaAvg').textContent   = avg;
    document.getElementById('metaPeak').textContent  = peak;

    const ctx = document.getElementById('loanChart').getContext('2d');

    // Gradient fill
    const gradient = ctx.createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(79,127,255,0.18)');
    gradient.addColorStop(1, 'rgba(79,127,255,0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'Peminjaman',
                data: values,
                borderColor: '#4f7fff',
                backgroundColor: gradient,
                fill: true,
                tension: 0.45,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#4f7fff',
                pointBorderWidth: 2.5,
                borderWidth: 2.5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#111827',
                    titleColor: '#9ca3af',
                    bodyColor: '#fff',
                    padding: 12,
                    cornerRadius: 10,
                    callbacks: {
                        label: ctx => ` ${ctx.parsed.y} peminjaman`
                    }
                }
            },
            scales: {
                x: {
                    ticks: { color: '#9ca3af', font: { size: 11, weight: '600' } },
                    grid: { display: false },
                    border: { display: false }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#9ca3af',
                        font: { size: 11 },
                        stepSize: 1,
                        callback: v => Number.isInteger(v) ? v : ''
                    },
                    grid: { color: '#f3f4f6', drawBorder: false },
                    border: { display: false }
                }
            }
        }
    });
</script>
@endpush