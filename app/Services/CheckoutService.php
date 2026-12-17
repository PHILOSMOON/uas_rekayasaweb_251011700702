<?php

namespace App\Services;

use App\Exceptions\StokTidakCukupException;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * ATURAN BISNIS TOKOLOKAL (Tugas 3):
 *  1. Checkout dibungkus DB::transaction (semua berhasil atau semua dibatalkan).
 *  2. Stok berkurang otomatis; pesanan DITOLAK bila stok tidak cukup.
 *  3. Total harga dihitung di SERVER dari harga produk di database, bukan dari input pengguna.
 */
class CheckoutService
{
    /**
     * @param  array<int, array{produk_id:int|string, jumlah:int|string}>  $items
     *
     * @throws StokTidakCukupException
     */
    public function checkout(Pelanggan $pelanggan, array $items, string $alamat, ?string $catatan = null): Pesanan
    {
        // Gabungkan baris produk yang sama agar tidak melanggar unique(pesanan_id, produk_id)
        $jumlahPerProduk = collect($items)
            ->groupBy(fn ($item) => (int) $item['produk_id'])
            ->map(fn ($group) => (int) $group->sum(fn ($item) => (int) $item['jumlah']))
            ->filter(fn ($jumlah) => $jumlah > 0);

        if ($jumlahPerProduk->isEmpty()) {
            throw new StokTidakCukupException('Pilih minimal satu produk dengan jumlah lebih dari 0.');
        }

        return DB::transaction(function () use ($pelanggan, $jumlahPerProduk, $alamat, $catatan) {
            // lockForUpdate: mencegah dua checkout bersamaan menjual stok yang sama (race condition)
            $produk = Produk::query()
                ->whereIn('id', $jumlahPerProduk->keys())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            $baris = [];

            foreach ($jumlahPerProduk as $produkId => $jumlah) {
                $item = $produk->get($produkId);

                if (! $item || ! $item->aktif) {
                    throw new StokTidakCukupException("Produk #{$produkId} tidak tersedia.");
                }

                if ($item->stok < $jumlah) {
                    throw new StokTidakCukupException(
                        "Stok \"{$item->nama}\" tidak cukup (tersisa {$item->stok}, diminta {$jumlah})."
                    );
                }

                $subtotal = $item->harga * $jumlah; // harga dari DB, BUKAN dari request
                $total += $subtotal;
                $baris[] = [
                    'produk' => $item,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $item->harga,
                    'subtotal' => $subtotal,
                ];
            }

            $pesanan = Pesanan::create([
                'kode' => 'INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'pelanggan_id' => $pelanggan->id,
                'total' => $total,
                'status' => 'menunggu',
                'alamat_pengiriman' => $alamat,
                'catatan' => $catatan,
            ]);

            foreach ($baris as $b) {
                $pesanan->detail()->create([
                    'produk_id' => $b['produk']->id,
                    'jumlah' => $b['jumlah'],
                    'harga_satuan' => $b['harga_satuan'],
                    'subtotal' => $b['subtotal'],
                ]);

                $b['produk']->decrement('stok', $b['jumlah']); // stok berkurang otomatis
            }

            return $pesanan->load('detail.produk');
        });
    }

    /** Pembatalan mengembalikan stok, juga di dalam transaksi. */
    public function batalkan(Pesanan $pesanan): Pesanan
    {
        return DB::transaction(function () use ($pesanan) {
            $pesanan = Pesanan::query()->with('detail')->lockForUpdate()->findOrFail($pesanan->id);

            if ($pesanan->status === 'batal') {
                return $pesanan;
            }

            foreach ($pesanan->detail as $d) {
                Produk::query()->whereKey($d->produk_id)->increment('stok', $d->jumlah);
            }

            $pesanan->update(['status' => 'batal']);

            return $pesanan;
        });
    }
}
