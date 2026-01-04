<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('nama_pakan'); // Nama pakan ternak [cite: 40]
        $table->string('kategori');   // Contoh: Unggas, Ruminansia [cite: 34]
        $table->decimal('harga_beli', 15, 2); // Digunakan untuk hitung nilai aset [cite: 23]
        $table->decimal('harga_jual', 15, 2); // Harga dasar untuk transaksi 
        $table->timestamps();
     });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
