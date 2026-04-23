<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Book;

class Loan extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
    public function calculateDenda($kondisi, $hargaBuku)
    {
        // 1. Denda Keterlambatan (Misal: Rp 2.000 per hari)
        $hariTerlambat = 0;
        if (now() > $this->deadline) {
            $hariTerlambat = now()->diffInDays($this->deadline);
        }
        $dendaLate = $hariTerlambat * 2000;

        // 2. Denda Kerusakan (Berdasarkan Harga Buku)
        $multiplier = [
            'baik' => 0,
            'rusak_ringan' => 0.1, // 10%
            'rusak_berat' => 0.5,  // 50%
            'hilang' => 1.0        // 100%
        ];
        $dendaDamage = $hargaBuku * ($multiplier[$kondisi] ?? 0);

        return $dendaLate + $dendaDamage;
    }

    public function hitungDendaBerjalan()
    {
        if ($this->status == 'dipinjam' && now() > $this->deadline) {
            $hari_terlambat = now()->diffInDays($this->deadline);
            return $hari_terlambat * 2000; // Misal denda 2rb per hari
        }
        return $this->total_denda; // Jika sudah kembali, ambil denda yang sudah fix
    }
}
