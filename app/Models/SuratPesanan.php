<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPesanan extends Model
{
    use HasFactory;

    // 1. Mengizinkan sistem memasukkan data ke semua kolom, kecuali kolom 'id'
    protected $guarded = ['id'];

    // 2. Relasi ke Tabel Anak (Satu Surat Pesanan punya BANYAK Barang)
    public function barangs()
    {
        return $this->hasMany(SuratPesananBarang::class);
    }

    // 3. Relasi ke Tabel Signature (Satu Surat ditandatangani SATU PPK)
    public function signature()
    {
        return $this->belongsTo(Signature::class);
    }

    // 4. Relasi ke Tabel Rekanan (Mandor akan mencari data ke tabel rekanans berdasarkan rekanan_id)
    public function rekanan()
    {
        return $this->belongsTo(Rekanan::class);
    }

    // 5. Relasi ke Tabel Template (Mandor akan mencari isi dokumen ke tabel templates berdasarkan template_id)
    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}