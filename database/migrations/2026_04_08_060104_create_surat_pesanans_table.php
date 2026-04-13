<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_pesanans', function (Blueprint $table) {
            $table->id();
            
            // Kolom ini nullable karena diisi nanti pas staf BPS klik ikon Edit/Pensil
            $table->string('nomor_surat_pesanan')->unique()->nullable();
            
            // Judul diisi di form pertama (wajib)
            $table->string('judul_pekerjaan');
            
            // Relasi ke 8 Dropdown DIPA (diisi di form pertama)
            $table->unsignedBigInteger('program_id')->nullable();
            $table->unsignedBigInteger('kegiatan_id')->nullable();
            $table->unsignedBigInteger('output_id')->nullable();
            $table->unsignedBigInteger('sub_output_id')->nullable();
            $table->unsignedBigInteger('komponen_id')->nullable();
            $table->unsignedBigInteger('sub_komponen_id')->nullable();
            $table->unsignedBigInteger('akun_id')->nullable();
            $table->unsignedBigInteger('detil_id')->nullable();

            // Relasi ke tabel Signature (Penandatangan PPK) - Diisi Nanti
            $table->unsignedBigInteger('signature_id')->nullable();

            // Data Vendor & Waktu - Diisi Nanti
            $table->string('nama_penyedia')->nullable();
            $table->string('alamat_penyedia')->nullable();
            $table->string('nama_penanggung_jawab')->nullable();
            $table->string('jabatan_penanggung_jawab')->nullable();
            $table->date('tgl_mulai')->nullable();
            $table->date('tgl_selesai')->nullable();
            $table->date('tanggal_cetak')->nullable();
            $table->string('lokasi_pekerjaan')->nullable();

            // Total Keseluruhan - Dihitung Nanti
            $table->bigInteger('semua_total')->nullable();
            $table->string('terbilang')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_pesanans');
    }
};