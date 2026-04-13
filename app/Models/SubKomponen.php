<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubKomponen extends Model
{
    protected $fillable = [
        'komponen_id',
        'kode_sub_komponen',
        'uraian_sub_komponen'
    ];

    // relasi ke Komponen
    public function komponen()
    {
        return $this->belongsTo(Komponen::class);
    }

    // accessor kode lengkap
    public function getKodeLengkapAttribute()
    {
        return $this->komponen->kode_lengkap . '.' . $this->kode_sub_komponen;
    }
}