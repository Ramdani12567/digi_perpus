<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('siswa.dashboard', [
            'pinjaman_aktif' => Loan::where('user_id', $user->id)->where('status', 'dipinjam')->count(),
            'total_denda' => Loan::where('user_id', $user->id)->sum('total_denda'),
            'riwayat' => Loan::where('user_id', $user->id)->take(5)->latest()->get()
        ]);
    }
}