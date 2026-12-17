<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            // restrictOnDelete: kategori yang masih punya produk tidak boleh dihapus
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->string('nama', 150);
            $table->string('slug', 170)->unique();
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('harga');          // dalam Rupiah (tanpa desimal)
            $table->unsignedInteger('stok')->default(0);
            $table->string('foto')->nullable();        // path pada disk "public"
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index('nama');                     // mempercepat pencarian
            $table->index(['aktif', 'kategori_id']);   // filter katalog
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
