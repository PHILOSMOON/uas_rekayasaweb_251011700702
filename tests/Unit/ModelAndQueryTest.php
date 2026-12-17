<?php

namespace Tests\Unit;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ModelAndQueryTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_helper_pada_model_user_bekerja_dengan_benar(): void
    {
        $admin = new User(['name' => 'Admin', 'email' => 'a@test.com', 'password' => 'secret']);
        $admin->role = User::ROLE_ADMIN;

        $pelanggan = new User(['name' => 'Pelanggan', 'email' => 'p@test.com', 'password' => 'secret']);
        $pelanggan->role = User::ROLE_PELANGGAN;

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($pelanggan->isAdmin());
    }

    public function test_eager_loading_pesanan_mencegah_n_plus_1_query(): void
    {
        $kategori = Kategori::factory()->create();
        $produk = Produk::factory()->create(['kategori_id' => $kategori->id, 'stok' => 100]);
        $checkout = app(CheckoutService::class);

        foreach (range(1, 5) as $i) {
            $pelanggan = Pelanggan::factory()->create();
            $checkout->checkout($pelanggan, [['produk_id' => $produk->id, 'jumlah' => 1]], 'Alamat '.$i);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();

        $daftar = Pesanan::with(['pelanggan.user', 'detail.produk'])->get();
        foreach ($daftar as $p) {
            $_ = $p->pelanggan->user->name;
            foreach ($p->detail as $d) {
                $__ = $d->produk->nama;
            }
        }

        // Tanpa eager loading akan butuh 1 + 5 + 5 + 5 + 5 = 21 query; dengan eager loading konstan <= 5 query
        $this->assertLessThanOrEqual(5, count(DB::getQueryLog()));
    }
}
