<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    protected $table = 'tbl_portofolio';

    public $timestamps = false;

    protected $fillable = [
        'profil_id',
        'judul',
        'tahun',
        'kategori',
        'deskripsi',
        'link_demo',
        'link_github',
        'link_detail',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'profil_id' => 'integer',
            'urutan' => 'integer',
        ];
    }
}
