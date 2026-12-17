<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutBusinessRuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_mengurangi_stok_dan_menghitung_total_di_server(): void
    {
        $user = User::factory()->create();
        Pelanggan::factory()->create(['user_id' => $user->id]);
        $kategori = Kategori::factory()->create();

        $produkA = Produk::factory()->create(['kategori_id' => $kategori->id, 'harga' => 15000, 'stok' => 10]);
        $produkB = Produk::factory()->create(['kategori_id' => $kategori->id, 'harga' => 25000, 'stok' => 5]);

        // Mengirim total/harga_satuan palsu di request tidak akan memengaruhi perhitungan server
        $response = $this->actingAs($user)->post(route('pesanan.store'), [
            'alamat_pengiriman' => 'Jl. Raya Serpong No. 10',
            'total' => 1,
            'items' => [
                ['produk_id' => $produkA->id, 'jumlah' => 2, 'harga_satuan' => 1],
                ['produk_id' => $produkB->id, 'jumlah' => 1],
            ],
        ]);

        $pesanan = Pesanan::firstOrFail();
        $response->assertRedirect(route('pesanan.show', $pesanan));

        // Total wajib (2 * 15000) + (1 * 25000) = 55000
        $this->assertSame(55000, $pesanan->total);
        $this->assertSame(8, $produkA->fresh()->stok);
        $this->assertSame(4, $produkB->fresh()->stok);
    }

    public function test_checkout_ditolak_dan_rollback_bila_stok_tidak_cukup(): void
    {
        $user = User::factory()->create();
        Pelanggan::factory()->create(['user_id' => $user->id]);
        $kategori = Kategori::factory()->create();

        $produkCukup = Produk::factory()->create(['kategori_id' => $kategori->id, 'harga' => 10000, 'stok' => 10]);
        $produkKurang = Produk::factory()->create(['kategori_id' => $kategori->id, 'harga' => 20000, 'stok' => 2]);

        $response = $this->actingAs($user)
            ->from(route('pesanan.create'))
            ->post(route('pesanan.store'), [
                'alamat_pengiriman' => 'Jl. Merdeka No. 1',
                'items' => [
                    ['produk_id' => $produkCukup->id, 'jumlah' => 3],
                    ['produk_id' => $produkKurang->id, 'jumlah' => 5], // melebihi stok 2
                ],
            ]);

        $response->assertRedirect(route('pesanan.create'));
        $response->assertSessionHas('error');

        // Karena memakai DB::transaction, stok produkCukup TIDAK ikut berkurang
        $this->assertSame(0, Pesanan::count());
        $this->assertSame(10, $produkCukup->fresh()->stok);
        $this->assertSame(2, $produkKurang->fresh()->stok);
    }
}
