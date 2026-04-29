<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staffmud extends Model
{
    use HasFactory;

    protected $table = 'staffmuds';

    protected $fillable = [
        'nama',
        'nim',
        'prodi',
        'whatsapp',
        'pilsatu',
        'pildua',
        'link',
    ];
}
