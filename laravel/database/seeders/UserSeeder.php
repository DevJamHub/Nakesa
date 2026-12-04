<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// Week 11 — akun untuk login JWT (POST /api/login), sama dengan akun demo aplikasi NAKESA utama.
// Password ditulis biasa di sini; cast 'hashed' di Model User otomatis menyimpannya sebagai hash bcrypt.
// Jalankan: php artisan db:seed --class=UserSeeder   (tidak menghapus data layanan)
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // updateOrCreate: aman dijalankan berkali-kali, akunnya tidak dobel.
        User::updateOrCreate(
            ['email' => 'siti@nakesa.test'],
            ['name' => 'Siti Aminah', 'password' => 'nakesa123'],
        );
    }
}
