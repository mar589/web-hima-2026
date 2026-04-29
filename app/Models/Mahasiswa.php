<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;
    protected $table = 'students';

    protected $fillable = [
        'nim',
        'password',
        'prodi',
        'nama',
    ];

    public function staffmuds()
    {
        return $this->hasMany(Staffmud::class, 'mahasiswa_id');
    }
}
