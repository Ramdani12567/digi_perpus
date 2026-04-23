<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil Data Widget
        $data = [
            'total_buku'    => Book::sum('stok'),
            'buku_dipinjam' => Loan::where('status', 'dipinjam')->count(),
            'total_anggota' => User::where('role', 'siswa')->count(),
            'total_denda'   => Loan::sum('total_denda'),
        ];

        // 2. Ambil Data Chart (Peminjaman 7 Hari Terakhir)
        $peminjaman = Loan::select(DB::raw("DATE_FORMAT(created_at, '%d %M') as date"), DB::raw('count(*) as total'))
            ->where('created_at', '>', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $chart_labels = $peminjaman->pluck('date');
        $chart_values = $peminjaman->pluck('total');

        return view('admin.dashboard', compact('data', 'chart_labels', 'chart_values'));
    }
}
