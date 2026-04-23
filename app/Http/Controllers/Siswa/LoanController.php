<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Daftar Buku
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $books = Book::latest()->get();

        return view('siswa.pinjam', compact('books'));
    }

    /*
    |--------------------------------------------------------------------------
    | Form Pinjam Buku
    |--------------------------------------------------------------------------
    */
    public function create(Book $book)
    {
        if ($book->stok <= 0) {
            return redirect()
                ->route('siswa.buku.index')
                ->with('error', 'Stok buku habis!');
        }

        return view('siswa.pinjam.create', compact('book'));
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Pengajuan Pinjam
    |--------------------------------------------------------------------------
    */
    public function store(Book $book)
    {
        if ($book->stok <= 0) {
            return back()->with('error', 'Stok buku habis!');
        }

        // Maksimal 3 buku aktif
        $cekPinjaman = Loan::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'dipinjam'])
            ->count();

        if ($cekPinjaman >= 3) {
            return back()->with('error', 'Maksimal peminjaman 3 buku!');
        }

        // Cegah pinjam buku yang sama
        $already = Loan::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'dipinjam'])
            ->exists();

        if ($already) {
            return back()->with('error', 'Buku sudah diajukan / sedang dipinjam!');
        }

        DB::beginTransaction();

        try {
            /*
            IMPORTANT:
            stok JANGAN dikurangi di sini.
            stok hanya berkurang saat ADMIN approve.
            status awal = pending
            */

            Loan::create([
                'user_id'        => Auth::id(),
                'book_id'        => $book->id,
                'tanggal_pinjam' => now(),
                'deadline'       => now()->addDays(7),
                'status'         => 'pending',
            ]);

            DB::commit();

            return redirect()
                ->route('siswa.riwayat')
                ->with('success', 'Pengajuan peminjaman berhasil!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with(
                'error',
                'Terjadi kesalahan, silakan coba lagi.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Riwayat Peminjaman
    |--------------------------------------------------------------------------
    */
    public function riwayat()
    {
        $loans = Loan::where('user_id', Auth::id())
            ->with('book')
            ->latest()
            ->paginate(10);

        return view('siswa.riwayat', compact('loans'));
    }
}