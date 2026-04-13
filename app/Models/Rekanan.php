<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rekanan extends Model
{
    use HasFactory;

    protected $table = 'rekanans';

    protected $fillable = [
        'nama_perusahaan',
        'alamat_perusahaan',
        'bidang_kegiatan',
        'npwp',
        'penanggungjawab',
        'jabatan',
        'no_telp',
        'nama_bank',
        'no_rekening'
    ];
}