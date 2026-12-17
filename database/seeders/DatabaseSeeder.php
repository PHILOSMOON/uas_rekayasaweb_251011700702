<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Akun uji (satu per role) ---
        $admin = User::factory()->admin()->create([
            'name' => 'Admin TokoLokal',
            'email' => 'admin@tokolokal.test',
        ]);

        $akunPelanggan = User::factory()->create([
            'name' => 'Pelanggan Uji',
            'email' => 'pelanggan@tokolokal.test',
        ]);
        Pelanggan::factory()->create(['user_id' => $akunPelanggan->id]);

        // --- 9 pelanggan tambahan (total 10 pelanggan) ---
        Pelanggan::factory()->count(9)->create();

        // --- 6 kategori nyata ---
        $kategori = collect(['Makanan Ringan', 'Minuman', 'Kerajinan Tangan', 'Fashion', 'Pertanian', 'Kosmetik Alami'])
            ->map(fn ($nama) => Kategori::create([
                'nama' => $nama,
                'slug' => Str::slug($nama),
                'deskripsi' => 'Produk UMKM kategori '.$nama.'.',
            ]));

        // --- 24 produk tersebar di kategori ---
        foreach (range(1, 24) as $i) {
            Produk::factory()->create(['kategori_id' => $kategori->random()->id]);
        }

        // --- 10 pesanan contoh (satu per pelanggan) lewat service checkout (stok & total dihitung server) ---
        $checkout = app(CheckoutService::class);
        foreach (Pelanggan::query()->inRandomOrder()->take(10)->get() as $pelanggan) {
            $items = Produk::query()->inRandomOrder()->take(rand(1, 3))->get()
                ->map(fn ($p) => ['produk_id' => $p->id, 'jumlah' => rand(1, 2)])
                ->all();

            $checkout->checkout($pelanggan, $items, $pelanggan->alamat ?? 'Alamat contoh', null);
        }
    }
}
