<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Output extends Model
{
    protected $fillable = [
        'kegiatan_id',
        'kode_output',
        'uraian_output'
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    
    public function getKodeLengkapAttribute()
    {
        return $this->kegiatan->kode_lengkap . '.' . $this->kode_output;
    }
}