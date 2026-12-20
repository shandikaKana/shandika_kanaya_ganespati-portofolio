<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sertifikatpelatihan extends Model
{
    use HasFactory;

    protected $table = 'sertifikatpelatihans';

    protected $fillable = [
        'jenis_kegiatan',
        'nama_file',
        'nama_mata_kuliah',
        'file_sertifikat',
        'tanggal_diselenggarakan',
    ];
}
