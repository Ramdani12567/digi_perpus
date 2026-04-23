<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use App\Models\Book;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Book::query();

        // Filter Search
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                ->orWhere('penulis', 'like', '%' . $request->search . '%');
        }

        // Filter Genre
        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }

        $books = $query->latest()->get();
        return view('siswa.buku.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Loan $loan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Loan $loan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Loan $loan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Loan $loan)
    {
        //
    }

    public function returnStore(Request $request, Loan $loan)
    {
        $harga = $loan->book->harga_buku;

        // 1. Hitung Denda Keterlambatan (Otomatis)
        $hariTerlambat = 0;
        if (now() > $loan->deadline) {
            $hariTerlambat = now()->diffInDays($loan->deadline);
        }
        $dendaTelat = $hariTerlambat * 2000; // Misal 2rb per hari

        // 2. Hitung Denda Kerusakan (Berdasarkan Harga Buku)
        $persen = [
            'baik' => 0,
            'rusak_ringan' => 0.1, // 10%
            'rusak_berat' => 0.5,  // 50%
            'hilang' => 1.0        // 100%
        ];
        $dendaRusak = $harga * $persen[$request->kondisi];

        // Update Data
        $loan->update([
            'tanggal_kembali' => now(),
            'denda_keterlambatan' => $dendaTelat,
            'denda_kerusakan' => $dendaRusak,
            'kondisi_buku_kembali' => $request->kondisi,
            'status' => 'kembali'
        ]);

        // Tambah stok buku kembali
        $loan->book->increment('stok');

        return redirect()->back()->with('success', 'Buku dikembalikan. Total denda: Rp' . ($dendaTelat + $dendaRusak));
    }
}
