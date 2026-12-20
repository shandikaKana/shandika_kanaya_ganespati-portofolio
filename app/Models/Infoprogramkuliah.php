<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Infoprogramkuliah extends Model
{
    use HasFactory;

    protected $table = 'info_program_kuliahs';

    protected $fillable = [
        'jenjang',
        'jurusan',
    ];
}
