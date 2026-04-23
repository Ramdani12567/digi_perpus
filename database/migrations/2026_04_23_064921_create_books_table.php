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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('image')->nullable(); // HAPUS ->after('judul') di sini
            $table->string('penulis');
            $table->string('genre'); // Pastikan kolom genre juga ada jika controller membutuhkannya
            $table->integer('stok');
            $table->decimal('harga_buku', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
