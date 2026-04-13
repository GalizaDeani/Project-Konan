<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dipa extends Model
{
    protected $table = 'dipas';

    protected $fillable = [
        'tahun',
        'no_dipa',
        'tanggal_dipa'
    ];
}