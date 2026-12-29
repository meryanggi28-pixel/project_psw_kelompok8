<?php

namespace Database\Seeders;

use App\Models\Profil;
use Illuminate\Database\Seeder;

class ProfilSeeder extends Seeder
{
    public function run(): void
    {
        Profil::create([
            'sejarah' => 'SMA Bintang Timur 1 Balige didirikan pada...',
            'visi_misi' => 'Visi: Menjadi sekolah unggul... Misi: 1. Melaksanakan...',
            'struktur_organisasi' => 'default_struktur.jpg',
            'tugas_tanggung_jawab' => 'Tugas Kepala Sekolah: ... Tugas Guru: ...'
        ]);
    }
}