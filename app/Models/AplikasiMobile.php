<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AplikasiMobile extends Model
{
    use HasFactory;

    protected $table = 'aplikasi_mobiles';

    protected $fillable = [
        'id_aplikasi',
        'gambar',
        'nama_aplikasi',
        'developer',
        'versi',
        'deskripsi',
        'kategori',
        'platform',
    ];
}
