<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Produk> */
class ProdukFactory extends Factory
{
    public function definition(): array
    {
        $nama = fake()->unique()->words(3, true);

        return [
            'kategori_id' => Kategori::factory(),
            'nama' => Str::title($nama),
            'slug' => Str::slug($nama).'-'.fake()->unique()->numberBetween(1, 999999),
            'deskripsi' => fake()->paragraph(),
            'harga' => fake()->numberBetween(5, 300) * 1000,
            'stok' => fake()->numberBetween(5, 100),
            'foto' => null,
            'aktif' => true,
        ];
    }
}
