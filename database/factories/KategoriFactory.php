<?php

namespace Database\Factories;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Kategori> */
class KategoriFactory extends Factory
{
    public function definition(): array
    {
        $nama = fake()->unique()->words(2, true);

        return [
            'nama' => Str::title($nama),
            'slug' => Str::slug($nama).'-'.fake()->unique()->numberBetween(1, 99999),
            'deskripsi' => fake()->sentence(),
        ];
    }
}
