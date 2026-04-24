<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index()
    {
        $books = Book::latest()->get();

        $wishlistedIds = Wishlist::where('user_id', Auth::id())
            ->pluck('book_id')
            ->toArray();

        return view('siswa.pinjam', compact('books', 'wishlistedIds'));
    }

    public function create(Book $book)
    {
        if ($book->stok <= 0) {
            return redirect()
                ->route('siswa.buku.index')
                ->with('error', 'Stok buku habis!');
        }

        return view('siswa.pinjam.create', compact('book'));
    }

    public function store(Book $book)
    {
        if ($book->stok <= 0) {
            return back()->with('error', 'Stok buku habis!');
        }

        $cekPinjaman = Loan::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'dipinjam'])
            ->count();

        if ($cekPinjaman >= 3) {
            return back()->with('error', 'Maksimal peminjaman 3 buku!');
        }

        $already = Loan::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'dipinjam'])
            ->exists();

        if ($already) {
            return back()->with('error', 'Buku sudah diajukan / sedang dipinjam!');
        }

        DB::beginTransaction();

        try {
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

            return back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }

    public function riwayat()
    {
        $loans = Loan::where('user_id', Auth::id())
            ->with('book')
            ->latest()
            ->paginate(10);

        return view('siswa.riwayat', compact('loans'));
    }
}