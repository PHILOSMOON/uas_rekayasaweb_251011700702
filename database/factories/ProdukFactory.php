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
        $contohNama = [
            'Keripik Pisang Cokelat Lumer',
            'Sambal Bawang Rumahan Botol',
            'Kopi Robusta Lampung Bubuk',
            'Tas Rajut Tali Kur Handmade',
            'Batik Tulis Madura Sutra',
            'Madu Klanceng Murni Botol',
            'Sabun Susu Kambing Etawa',
            'Kacang Mete Panggang Wonogiri',
        ];

        $nama = fake()->randomElement($contohNama).' '.fake()->unique()->numberBetween(1, 999);

        return [
            'kategori_id' => Kategori::factory(),
            'nama' => $nama,
            'slug' => Str::slug($nama).'-'.fake()->unique()->numberBetween(1000, 999999),
            'deskripsi' => 'Produk olahan UMKM lokal berkualitas dengan bahan pilihan dan kemasan rapi.',
            'harga' => fake()->numberBetween(10, 150) * 1000,
            'stok' => fake()->numberBetween(10, 60),
            'foto' => null,
            'aktif' => true,
        ];
    }
}
