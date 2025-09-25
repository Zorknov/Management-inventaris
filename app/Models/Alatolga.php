<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alatolga extends Model
{
     protected $fillable = [
        'nama_barang',
        'status_barang',
        'gambar',
        'jumlah_barang',
    ];
}
