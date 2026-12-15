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
        Schema::create('paket_penyewaans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket', 100)->unique();
            $table->foreignId('peralatan_id')->constrained('peralatans')->cascadeOnUpdate()->restrictOnDelete();
            $table->decimal('harga', 12, 2);
            $table->string('lama_sewa', 50);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_penyewaans');
    }
};
