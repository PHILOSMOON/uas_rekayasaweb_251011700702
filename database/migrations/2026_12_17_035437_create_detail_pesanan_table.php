<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id();
            // detail ikut terhapus bila pesanan dihapus
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            // produk yang sudah pernah dipesan tidak boleh dihapus (jaga riwayat)
            $table->foreignId('produk_id')->constrained('produk')->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('harga_satuan'); // snapshot harga saat checkout
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();

            $table->unique(['pesanan_id', 'produk_id']); // satu produk satu baris per pesanan
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
