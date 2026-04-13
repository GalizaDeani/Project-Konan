<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_pesanans', function (Blueprint $table) {
            // 1. Buang kolom-kolom teks yang lama (Pembersihan)
            $table->dropColumn([
                'nama_penyedia', 
                'alamat_penyedia', 
                'nama_penanggung_jawab', 
                'jabatan_penanggung_jawab'
            ]);
            
            // 2. Tambahkan kolom relasi ID Rekanan yang baru
            $table->unsignedBigInteger('rekanan_id')->nullable()->after('nomor_surat_pesanan');

            // 3. Tambahkan kolom Template ID yang sempat kelupaan
            $table->unsignedBigInteger('template_id')->nullable()->after('judul_pekerjaan');
        });
    }

    public function down(): void
    {
        Schema::table('surat_pesanans', function (Blueprint $table) {
            // Ini adalah perintah 'Undo' jika suatu saat kamu melakukan rollback
            $table->dropColumn(['rekanan_id', 'template_id']);
            
            $table->string('nama_penyedia')->nullable();
            $table->string('alamat_penyedia')->nullable();
            $table->string('nama_penanggung_jawab')->nullable();
            $table->string('jabatan_penanggung_jawab')->nullable();
        });
    }
};