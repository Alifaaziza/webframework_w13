<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $fillable = [
    'nama_jurusan',
    'nama_dekan',
    'jumlah_mahasiswa',
    'file'
];
}
