<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Projectunggulanpribadi;

class ProjectunggulanpribadiSeeder extends Seeder
{
    public function run(): void
    {
        Projectunggulanpribadi::create([
            'nama_project'     => 'Sistem Portofolio & Admin Dashboard Laravel',
            'project_unggulan' => 'Aplikasi web responsif dengan manajemen konten dinamis dan antarmuka modern.',
            'link_project'     => 'https://github.com/shandikaKana',
            'skill'            => ['laravel', 'ui/ux', 'html, css, js', 'figma'],
        ]);
    }
}
