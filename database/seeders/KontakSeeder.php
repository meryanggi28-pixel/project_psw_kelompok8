<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KontakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\Kontak::create([
        'alamat' => 'Jalan Pastor Sybrandus Van Rossum, Sangkar Nihuta, Kec. Balige, Toba, Sumatera Utara 22312',
        'email' => 'smabintangtimurb@gmail.com',
        'telepon' => '081337618222',
        'map_iframe' => 'https://www.google.com/maps/embed?pb=...' 
    ]);
}
}
