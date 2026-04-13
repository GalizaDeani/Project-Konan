<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Akun extends Model
{
    protected $fillable = [
        'sub_komponen_id',
        'kode_akun',
        'uraian_akun'
    ];

    // =========================
    // RELASI
    // =========================

    public function subKomponen()
    {
        return $this->belongsTo(SubKomponen::class);
    }

    // =========================
    // =========================

    public function getKodeLengkapAttribute()
    {
        return $this->subKomponen->kode_lengkap . '.' . $this->kode_akun;
    }
}