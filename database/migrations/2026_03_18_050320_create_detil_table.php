<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detil', function (Blueprint $table) {
            $table->id();

            // RELASI
            $table->foreignId('akun_id')
                  ->constrained('akuns')
                  ->cascadeOnDelete();

            // FIELD
            $table->string('kode_detil'); // 🔥 tambahan penting
            $table->string('uraian');

            $table->timestamps();

            // UNIQUE (pakai kode, bukan uraian)
            $table->unique(['akun_id', 'kode_detil']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detil');
    }
};