<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Pelanggan> */
class PelangganFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'telepon' => '08'.fake()->numerify('##########'),
            'alamat' => fake()->address(),
        ];
    }
}
