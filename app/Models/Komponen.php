<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komponen extends Model
{
    protected $fillable = [
        'sub_output_id',
        'kode_komponen',
        'uraian_komponen'
    ];

    // relasi ke Sub Output
    public function subOutput()
    {
        return $this->belongsTo(SubOutput::class);
    }

    public function getKodeLengkapAttribute()
    {
        return $this->subOutput->kode_lengkap . '.' . $this->kode_komponen;
    }
}