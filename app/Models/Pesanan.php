<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    public const STATUS = ['menunggu', 'diproses', 'selesai', 'batal'];

    // 'total' dan 'status' boleh diisi dari server (bukan dari input pengguna, lihat CheckoutService).
    protected $fillable = ['kode', 'pelanggan_id', 'total', 'status', 'alamat_pengiriman', 'catatan'];

    protected function casts(): array
    {
        return ['total' => 'integer'];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function produk(): BelongsToMany
    {
        return $this->belongsToMany(Produk::class, 'detail_pesanan')
            ->withPivot(['jumlah', 'harga_satuan', 'subtotal'])
            ->withTimestamps();
    }
}
