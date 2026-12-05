<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Week 12 · Task 01 — Add Image Field (padanan kolom `image` di tabel `programs` contoh PresidentKu).
// Kolom `gambar` hanya menyimpan PATH file, misalnya "layanan/Xk3…9a.jpg", bukan isi gambarnya.
// File fisiknya disimpan di storage/app/public/layanan/ (Task 02).
// nullable: layanan lama dari Week 9–11 belum punya gambar, dan tetap boleh ada.
// Dijalankan dengan: php artisan migrate   (dibatalkan dengan: php artisan migrate:rollback)
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->string('gambar')->nullable()->after('durasi_menit');
        });
    }

    public function down(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->dropColumn('gambar');
        });
    }
};
