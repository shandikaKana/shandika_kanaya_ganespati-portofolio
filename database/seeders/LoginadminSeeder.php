<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginadminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('loginadmin')->updateOrInsert(
            ['email' => 'shandika.kanaya.ganespati@gmail.com'],
            [
                'password' => Hash::make('adminshandika21##'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
