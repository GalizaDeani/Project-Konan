<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detil extends Model
{
    protected $table = 'detil';

    protected $fillable = [
        'akun_id',
        'kode_detil',
        'uraian'
    ];

    // =========================
    // RELASI
    // =========================

    public function akun()
    {
        return $this->belongsTo(Akun::class);
    }

    // =========================
    // KODE LENGKAP
    // =========================

    public function getKodeLengkapAttribute()
    {
        return $this->akun->kode_lengkap . '.' . $this->kode_detil;
    }
}