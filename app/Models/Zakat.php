<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zakat extends Model
{

    protected $fillable = [
        'nama',
        'no_urut',
        'jml_keluarga',
        'zakat_uang',
        'zakat_beras',
        'infaq_uang',
        'infaq_beras',
        'fidyah',
        'hari_fidyah',
        'beras_fidyah',
        'total_uang',
        'total_beras',
        'daftar_zakat_id',
    ];

    public function daftarZakat(){
        return $this->hasMany(DaftarZakat::class);
    }
}
