<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Informasipribadi extends Model
{
    use HasFactory;

    protected $table = 'informasipribadis';

    protected $fillable = [
        'nama_lengkap',
        'pendidikan_pertama',
        'pendidikan_kedua',
        'pendidikan_ketiga',
        'domisili_wilayah',
        'domisili_negara',
        'ringkasan_profile',
        'skill',
    ];
}
