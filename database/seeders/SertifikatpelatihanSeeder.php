<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sertifikatpelatihan;

class SertifikatpelatihanSeeder extends Seeder
{
    public function run(): void
    {
        Sertifikatpelatihan::create([
            'jenis_kegiatan'          => 'pelatihan',
            'nama_file'               => 'Sertifikat Web Development Laravel',
            'nama_mata_kuliah'        => 'Pemrograman Web',
            'file_sertifikat'         => 'sertifikat/contoh-sertifikat.pdf',
            'tanggal_diselenggarakan' => '2026-08-15',
        ]);
    }
}
