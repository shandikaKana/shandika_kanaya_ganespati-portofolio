<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settingakun extends Model
{
    use HasFactory;

    protected $table = 'settingakuns';

    protected $fillable = [
        'setting_akun_aktif',
        'aktifitas_harian',
    ];

    protected $casts = [
        'akun_aktif'       => 'boolean',
        'wajib_aktif'      => 'boolean',
        'aktifitas_harian' => 'array',
    ];
}
