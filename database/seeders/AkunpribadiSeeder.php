<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Akunpribadi;

class AkunpribadiSeeder extends Seeder
{
    public function run(): void
    {
        Akunpribadi::create([
            'nama_lengkap'        => 'Shandika',
            'email'               => 'shandika@example.com',
            'jabatan_atau_status' => 'Full-Stack Web Developer',
            'foto_profil'         => null,
        ]);
    }
}
