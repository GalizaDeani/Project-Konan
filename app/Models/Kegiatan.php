<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $fillable = [
        'program_id',
        'kode_kegiatan',
        'uraian_kegiatan'
    ];

    public function program()
{
    return $this->belongsTo(Program::class);
}

public function getKodeLengkapAttribute()
{
    return $this->program->kode_program . '.' . $this->kode_kegiatan;
}

}