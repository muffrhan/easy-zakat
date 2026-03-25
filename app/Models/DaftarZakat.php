<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaftarZakat extends Model
{
    protected $fillable = [
        'nama_daftar'
    ];

    public function zakat(){
        return $this->belongsTo(Zakat::class);
    }
}
