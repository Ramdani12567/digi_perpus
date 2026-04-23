<?php

namespace App\Exports;

use App\Models\Loan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LoanExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Mengambil data loan beserta relasi user, member, dan book
        return Loan::with(['user.member', 'book'])->get();
    }

    // Mengatur kolom apa saja yang muncul di Excel
    public function map($loan): array
    {
        return [
            $loan->id,
            $loan->user->member->nama_lengkap ?? $loan->user->name,
            $loan->book->judul,
            $loan->tanggal_pinjam,
            $loan->tanggal_kembali ?? '-',
            $loan->total_denda,
            $loan->status,
        ];
    }

    // Memberikan judul baris pertama di Excel
    public function headings(): array
    {
        return [
            'ID Transaksi',
            'Nama Peminjam',
            'Judul Buku',
            'Tgl Pinjam',
            'Tgl Kembali',
            'Total Denda',
            'Status',
        ];
    }
}
