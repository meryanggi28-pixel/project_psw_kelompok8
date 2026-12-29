<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Memanggil seeder yang sudah kita buat sebelumnya
        $this->call([
            UserSeeder::class,   // Membuat akun Admin & Guest
            ProfilSeeder::class, // Membuat data Sejarah, Visi-Misi, dll
        ]);
    }
}