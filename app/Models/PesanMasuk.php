<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesanMasuk extends Model
{
    protected $table = 'Pesan_masuk';

    protected $fillable = [
        'nama',
        'email',
        'provinsi',
        'kota',
        'pesan',
    ];
}
