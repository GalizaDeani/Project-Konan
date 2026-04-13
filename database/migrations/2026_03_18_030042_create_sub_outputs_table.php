<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_outputs', function (Blueprint $table) {
            $table->id();

            // relasi ke output
            $table->foreignId('output_id')
                  ->constrained('outputs')
                  ->cascadeOnDelete();

            // field utama
            $table->string('kode_sub_output', 20);
            $table->string('uraian_sub_output');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_outputs');
    }
};