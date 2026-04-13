<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komponens', function (Blueprint $table) {
            $table->id();

            // relasi ke sub output
            $table->foreignId('sub_output_id')
                  ->constrained('sub_outputs')
                  ->cascadeOnDelete();

            // field utama
            $table->string('kode_komponen', 20);
            $table->string('uraian_komponen');

            $table->timestamps();

            // optional: biar ga duplikat dalam 1 sub output
            $table->unique(['sub_output_id', 'kode_komponen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komponens');
    }
};