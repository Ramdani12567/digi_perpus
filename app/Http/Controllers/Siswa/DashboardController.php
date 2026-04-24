<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $warningDate = Carbon::today()->addDays(2);

        $notifications = Loan::with('book')
            ->where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_kembali', '<=', $warningDate)
            ->orderBy('tanggal_kembali', 'asc')
            ->get();

        return view('siswa.dashboard', [
            'pinjaman_aktif' => Loan::where('user_id', $user->id)
                ->where('status', 'dipinjam')
                ->count(),

            'total_denda' => Loan::where('user_id', $user->id)
                ->sum('total_denda'),

            'riwayat' => Loan::where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get(),

            'notifications' => $notifications,
        ]);
    }
}