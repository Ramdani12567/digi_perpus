<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'book'])->latest()->get();

        return view('admin.loans.index', compact('loans'));
    }

    public function approve(Loan $loan)
    {
        if ($loan->book->stok <= 0) {
            return back()->with('error', 'Stok buku habis!');
        }

        $loan->update([
            'status' => 'dipinjam'
        ]);

        $loan->book->decrement('stok');

        return back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    public function reject(Loan $loan)
    {
        $loan->update([
            'status' => 'ditolak'
        ]);

        return back()->with('success', 'Peminjaman berhasil ditolak.');
    }

    public function validasiPengembalian(Request $request, Loan $loan)
    {
        $request->validate([
            'kondisi_buku' => 'required'
        ]);

        $denda_telat = 0;
        $denda_kondisi = 0;
        $harga_buku = $loan->book->harga_buku ?? 0;

        /*
        |--------------------------------------------------------------------------
        | Hitung Denda Keterlambatan
        |--------------------------------------------------------------------------
        */
        if (now()->greaterThan($loan->deadline)) {
            $hariTelat = now()->diffInDays($loan->deadline);
            $denda_telat = $hariTelat * 2000;
        }

        /*
        |--------------------------------------------------------------------------
        | Hitung Denda Kondisi Buku
        |--------------------------------------------------------------------------
        */
        if ($request->kondisi_buku == 'rusak_ringan') {
            $denda_kondisi = $harga_buku * 0.1;
        }

        if ($request->kondisi_buku == 'rusak_berat') {
            $denda_kondisi = $harga_buku * 0.5;
        }

        if ($request->kondisi_buku == 'hilang') {
            $denda_kondisi = $harga_buku;
        }

        /*
        |--------------------------------------------------------------------------
        | Update Loan
        |--------------------------------------------------------------------------
        */
        $loan->update([
            'tanggal_kembali' => now(),
            'status' => 'kembali',
            'kondisi_buku' => $request->kondisi_buku,
            'total_denda' => $denda_telat + $denda_kondisi,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Kembalikan stok jika buku tidak hilang
        |--------------------------------------------------------------------------
        */
        if ($request->kondisi_buku !== 'hilang') {
            $loan->book->increment('stok');
        }

        return back()->with('success', 'Pengembalian berhasil diproses.');
    }

    /*
    |--------------------------------------------------------------------------
    | Export Excel (sementara CSV sederhana)
    |--------------------------------------------------------------------------
    */
    public function exportExcel()
    {
        $loans = Loan::with(['user', 'book'])->latest()->get();

        $filename = 'laporan-peminjaman.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($loans) {
            $file = fopen('php://output', 'w');

            // Header CSV
            fputcsv($file, [
                'Nama Siswa',
                'NISN',
                'Judul Buku',
                'Tanggal Pinjam',
                'Deadline',
                'Tanggal Kembali',
                'Status',
                'Total Denda'
            ]);

            // Data
            foreach ($loans as $loan) {
                fputcsv($file, [
                    $loan->user->name ?? '-',
                    $loan->user->member->nisn ?? '-',
                    $loan->book->judul ?? '-',
                    $loan->tanggal_pinjam ?? '-',
                    $loan->deadline ?? '-',
                    $loan->tanggal_kembali ?? '-',
                    $loan->status ?? '-',
                    $loan->total_denda ?? 0,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}