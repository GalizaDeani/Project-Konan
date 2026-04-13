<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('akuns', function (Blueprint $table) {
            $table->id();

            // relasi ke sub komponen
            $table->foreignId('sub_komponen_id')
                  ->constrained('sub_komponens')
                  ->cascadeOnDelete();

            // field utama
            $table->string('kode_akun', 20);
            $table->string('uraian_akun');

            $table->timestamps();

            // biar ga duplikat dalam 1 sub komponen
            $table->unique(['sub_komponen_id','kode_akun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('akuns');
    }
};