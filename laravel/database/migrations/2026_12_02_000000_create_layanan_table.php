<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Week 9 · Task 01 — Create Database Structure.
// Tabel `layanan` menyimpan layanan praktik NAKESA (padanan tabel `programs` di contoh PresidentKu).
// Dijalankan dengan: php artisan migrate   (dibatalkan dengan: php artisan migrate:rollback)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();                                              // id: BIGINT auto increment, primary key
            $table->string('nama', 100);                               // nama layanan, misal "Periksa Kehamilan"
            $table->text('deskripsi');                                 // penjelasan singkat untuk pasien
            $table->unsignedInteger('harga')->default(0);              // rupiah bulat, tanpa desimal
            $table->unsignedSmallInteger('durasi_menit')->default(30); // lama layanan, dipakai untuk slot booking
            $table->timestamps();                                      // created_at dan updated_at, diisi Eloquent otomatis
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
