<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Akunpribadi extends Model
{
    use HasFactory;

    protected $table = 'akunpribadis';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'jabatan_atau_status',
        'foto_profil',
    ];
}
