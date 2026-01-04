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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained(); // Mencatat kasir (Security) [cite: 12]
        $table->string('nomor_invoice')->unique();
        $table->decimal('subtotal', 15, 2); // Total sebelum pajak 
        $table->decimal('pajak_ppn', 15, 2); // Hitungan otomatis PPN 11% 
        $table->decimal('grand_total', 15, 2); // Total akhir yang dibayar 
        $table->timestamps();
     });

    // Membuat tabel detail transaksi (Nested Data) [cite: 8, 57]
    Schema::create('transaction_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('transaction_id')->constrained()->onDelete('cascade');
        $table->foreignId('product_id')->constrained();
        $table->integer('jumlah');
        $table->decimal('harga_satuan', 15, 2); // Harga saat transaksi terjadi
        $table->timestamps();
     });
    }
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
