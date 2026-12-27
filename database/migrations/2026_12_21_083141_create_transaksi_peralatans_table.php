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
        Schema::create('transaksi_peralatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('peralatan_id')->constrained('peralatans')->cascadeOnDelete();
            $table->string('nama_pelanggan');
            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali');
            $table->integer('lama_sewa');
            $table->integer('jumlah');
            $table->decimal('harga_perhari', 12, 2);
            $table->decimal('total_biaya', 12, 2);
            $table->enum('metode_pembayaran', ['Transfer Bank', 'E-Wallet', 'Cash']);
            $table->string('status')->default('Menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_peralatans');
    }
};
