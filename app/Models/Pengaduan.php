<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
    'nama_warga', 
    'blok_rumah', 
    'isi_aduan', 
    'gambar', 
    'status'
    ];
}
