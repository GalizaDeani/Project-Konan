<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_komponens', function (Blueprint $table) {
            $table->id();

            // relasi ke komponen
            $table->foreignId('komponen_id')
                  ->constrained('komponens')
                  ->cascadeOnDelete();

            // field utama
            $table->string('kode_sub_komponen', 20);
            $table->string('uraian_sub_komponen');

            $table->timestamps();

            // biar tidak duplikat dalam 1 komponen
            $table->unique(['komponen_id', 'kode_sub_komponen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_komponens');
    }
};