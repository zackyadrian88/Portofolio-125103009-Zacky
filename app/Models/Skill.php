<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $table = 'tbl_skill';

    public $timestamps = false;

    protected $fillable = [
        'profil_id',
        'kategori',
        'nama_skill',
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
