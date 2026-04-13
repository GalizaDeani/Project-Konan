<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_pesanan_barangs', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('surat_pesanan_id')->constrained('surat_pesanans')->onDelete('cascade');
            
            $table->string('nama_barang');
            $table->integer('qty');
            $table->string('satuan')->nullable(); 
            $table->text('spesifikasi');
            $table->bigInteger('harga_satuan');
            $table->bigInteger('subtotal');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_pesanan_barangs');
    }
};