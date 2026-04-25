<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('nisn', 20)
                ->unique();

            $table->string('nama_lengkap');

            $table->string('kelas');

            $table->text('alamat');

            $table->string('nomor_telepon', 15)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | EMAIL TETAP BOLEH ADA UNTUK DATA SISWA
            |--------------------------------------------------------------------------
            */

            $table->string('email')
                ->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};