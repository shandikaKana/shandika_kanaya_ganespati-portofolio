<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mediasosial;

class MediasosialSeeder extends Seeder
{
    public function run(): void
    {
        Mediasosial::create([
            'whatsapp'  => 'https://wa.me/+62-812-3456-7890',
            'instagram' => 'https://www.instagram.com/@username',
            'tiktok'    => 'https://www.tiktok.com/@username',
            'github'    => 'https://github.com/@username',
        ]);
    }
}
