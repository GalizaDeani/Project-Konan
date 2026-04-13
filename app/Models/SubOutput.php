<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubOutput extends Model
{
    protected $fillable = [
        'output_id',
        'kode_sub_output',
        'uraian_sub_output'
    ];

    public function output()
    {
        return $this->belongsTo(Output::class);
    }

    public function getKodeLengkapAttribute()
    {
        return $this->output->kode_lengkap . '.' . $this->kode_sub_output;
    }
}