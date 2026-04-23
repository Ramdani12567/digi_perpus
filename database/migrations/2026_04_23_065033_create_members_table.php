<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel users untuk login (Admin/Siswa)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Data Profil Lengkap Siswa
            $table->string('nisn', 20)->unique();
            $table->string('nama_lengkap');
            $table->string('kelas');
            $table->text('alamat');
            $table->string('nomor_telepon', 15);
            $table->string('email')->unique();

            // Untuk fitur aktivasi email
            $table->timestamp('email_verified_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
