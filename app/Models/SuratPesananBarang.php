<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPesananBarang extends Model
{
    use HasFactory;

    // 1. Mengizinkan sistem memasukkan data
    protected $guarded = ['id'];

    // 2. Relasi Balik ke Induk (Barang ini itu MILIK Surat Pesanan yang mana?)
    public function suratPesanan()
    {
        return $this->belongsTo(SuratPesanan::class);
    }
}