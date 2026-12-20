<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pengalamankerja;

class PengalamankerjaSeeder extends Seeder
{
    public function run(): void
    {
        Pengalamankerja::create([
            'nama_perusahaan' => 'Shandika Digital Studio',
            'devisi'          => 'Full-Stack Web Developer',
            'mulai_bekerja'   => '2025-01-10',
            'akhir_bekerja'   => null,
        ]);
    }
}
