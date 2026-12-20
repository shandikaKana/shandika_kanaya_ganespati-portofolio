<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Projectunggulanpribadi extends Model
{
    use HasFactory;

    protected $table = 'projectunggulanpribadis';

    protected $fillable = [
        'nama_project',
        'project_unggulan',
        'link_project',
        'skill',
    ];

    protected function casts(): array
    {
        return [
            'skill' => 'array',
        ];
    }
}
