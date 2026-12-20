<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengalamankerja extends Model
{
    use HasFactory;

    protected $table = 'pengalamankerjas';

    protected $fillable = [
        'nama_perusahaan',
        'devisi',
        'mulai_bekerja',
        'akhir_bekerja',
    ];
}
