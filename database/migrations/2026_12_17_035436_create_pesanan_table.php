<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            // riwayat pesanan harus tetap ada walau pelanggan akan dihapus -> restrict
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
            $table->unsignedBigInteger('total')->default(0);
            $table->enum('status', ['menunggu', 'diproses', 'selesai', 'batal'])->default('menunggu');
            $table->text('alamat_pengiriman');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index(['pelanggan_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
