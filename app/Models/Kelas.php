<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    

    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class);
    }

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function pertemuans()
    {
        return $this->hasMany(Pertemuan::class);
    }

}
