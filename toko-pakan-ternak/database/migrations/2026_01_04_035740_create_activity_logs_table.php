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
    Schema::create('activity_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Siapa yang beraksi [cite: 15]
        $table->string('action'); // Create, Update, atau Delete [cite: 15]
        $table->text('description'); // Deskripsi detail perubahan [cite: 15, 16]
        $table->json('data_lama')->nullable(); // Opsional: Untuk deteksi perubahan spesifik [cite: 16]
        $table->json('data_baru')->nullable(); // Opsional: Untuk deteksi perubahan spesifik [cite: 16]
        $table->timestamps(); // Waktu kejadian [cite: 15]
     });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
