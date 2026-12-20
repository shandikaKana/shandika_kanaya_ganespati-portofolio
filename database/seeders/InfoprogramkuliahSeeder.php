<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Infoprogramkuliah as InfoProgramModel;

class InfoprogramkuliahSeeder extends Seeder
{
   public function run(): void
    {
        $data = [
            ['jenjang' => 'S1', 'jurusan' => 'Teknik Informatika / Ilmu Komputer'],
            ['jenjang' => 'S1', 'jurusan' => 'Sistem Informasi'],
            ['jenjang' => 'D3', 'jurusan' => 'Sistem Informasi Akuntansi'],
            ['jenjang' => 'S1', 'jurusan' => 'Manajemen'],
            ['jenjang' => 'S2', 'jurusan' => 'Magister Ilmu Komputer'],
        ];

        foreach ($data as $item) {
            InfoProgramModel::create($item);
        }
    }
}
