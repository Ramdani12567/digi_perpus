<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        $admin = \App\Models\User::create([
            'name' => 'Admin Perpus',
            'username' => 'admin',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Akun Siswa
        $siswa = \App\Models\User::create([
            'name' => 'Siswa Teladan',
            'username' => 'siswa',
            'password' => bcrypt('password'),
            'role' => 'siswa',
        ]);

        // Data Member
        \App\Models\Member::create([
            'user_id' => $siswa->id,
            'nisn' => '1234567890',
            'nama_lengkap' => 'Siswa Teladan',
            'kelas' => 'XII RPL',
            'alamat' => 'Jl. Pendidikan No. 1',
            'nomor_telepon' => '08123456789',
            'email' => 'siswa@example.com',
        ]);
        // Contoh Buku
        \App\Models\Book::create([
            'judul' => 'Algoritma Pemrograman',
            'penulis' => 'Budi Raharjo',
            'genre' => 'Pendidikan', // ⬅️ tambahin ini biar ga error
            'stok' => 10,
            'harga_buku' => 95000
        ]);
    }
}
