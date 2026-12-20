<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Akunpribadi;
use App\Models\Settingakun;

class SettingakunSeeder extends Seeder
{
   public function run(): void
    {
        Settingakun::firstOrCreate(
            ['id' => 1],
            [
                'setting_akun_aktif' => 'Setting Akun Aktif',
                'aktifitas_harian'   => [
                    'senin'  => ['mulai' => '08.00', 'selesai' => '16.00', 'aktif' => true],
                    'selasa' => ['mulai' => '08.00', 'selesai' => '16.00', 'aktif' => true],
                    'rabu'   => ['mulai' => '08.00', 'selesai' => '16.00', 'aktif' => true],
                    'kamis'  => ['mulai' => '08.00', 'selesai' => '16.00', 'aktif' => true],
                    'jumat'  => ['mulai' => '08.00', 'selesai' => '16.00', 'aktif' => true],
                    'sabtu'  => ['mulai' => '08.00', 'selesai' => '16.00', 'aktif' => true],
                    'minggu' => ['mulai' => '08.00', 'selesai' => '16.00', 'aktif' => false],
                ],
            ]
        );
    }
}
