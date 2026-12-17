<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $kategori = Kategori::factory()->create();
        Produk::factory()->create(['kategori_id' => $kategori->id]);

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
