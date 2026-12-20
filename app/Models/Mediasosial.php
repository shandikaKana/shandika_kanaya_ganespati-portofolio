<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mediasosial extends Model
{
    protected $table = 'mediasosials';

    protected $fillable = [
        'whatsapp',
        'instagram',
        'tiktok',
        'github',
    ];
}
