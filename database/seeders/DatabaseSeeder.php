<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Member;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | AKUN ADMIN
        |--------------------------------------------------------------------------
        | Admin langsung verified supaya bisa login tanpa verifikasi email
        */

        $admin = User::create([
            'name' => 'Admin Perpus',
            'username' => 'admin',
            'email' => 'admin@perpus.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);


        /*
        |--------------------------------------------------------------------------
        | AKUN SISWA
        |--------------------------------------------------------------------------
        | Siswa belum verified → harus aktivasi email
        */

        $siswa = User::create([
            'name' => 'Siswa Teladan',
            'username' => 'siswa',
            'email' => 'siswa@example.com',
            'email_verified_at' => null,
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);


        /*
        |--------------------------------------------------------------------------
        | DATA MEMBER SISWA
        |--------------------------------------------------------------------------
        */

        Member::create([
            'user_id' => $siswa->id,
            'nisn' => '1234567890',
            'nama_lengkap' => 'Siswa Teladan',
            'kelas' => 'XII RPL',
            'alamat' => 'Jl. Pendidikan No. 1',
            'nomor_telepon' => '08123456789',
            'email' => 'siswa@example.com',
        ]);


        /*
        |--------------------------------------------------------------------------
        | CONTOH BUKU
        |--------------------------------------------------------------------------
        */

        Book::create([
            'judul' => 'Algoritma Pemrograman',
            'penulis' => 'Budi Raharjo',
            'genre' => 'Pendidikan',
            'stok' => 10,
            'harga_buku' => 95000,
        ]);
    }
}