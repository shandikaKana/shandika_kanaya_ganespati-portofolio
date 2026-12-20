<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Informasipribadi;

class InformasipribadiSeeder extends Seeder
{
   public function run(): void
    {
        Informasipribadi::create([
            'nama_lengkap'       => 'Shandika',
            'pendidikan_pertama' => 'S1 Informatika',
            'pendidikan_kedua'   => '-',
            'pendidikan_ketiga'  => '-',
            'domisili_wilayah'   => 'Jakarta Pusat',
            'domisili_negara'    => 'Indonesia',
            'ringkasan_profile'  => 'Saya adalah mahasiswa S1 Informatika di Universitas Bina Sarana Informatika (UBSI) yang memiliki minat tinggi dan fokus pada pengembangan aplikasi berbasis web. Memiliki pemahaman yang kuat dalam pemrograman berbasis objek serta pengembangan sistem front-end maupun back-end (Full-Stack Web Development). Terbiasa merancang dan membangun solusi digital yang fungsional, responsif, dan terstruktur. Saat ini aktif mencari peluang magang atau posisi Junior Developer untuk mengaplikasikan kemampuan teknis serta berkontribusi dalam pengembangan produk teknologi di lingkungan profesional.',
            'skill'              => 'laravel',
        ]);
    }
}
