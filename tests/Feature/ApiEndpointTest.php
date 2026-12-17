<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiEndpointTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_api_mengembalikan_token_dan_endpoint_terproteksi_menolak_tanpa_token(): void
    {
        $admin = User::factory()->admin()->create();

        $this->getJson('/api/v1/me')->assertStatus(401)->assertJson(['success' => false]);

        $login = $this->postJson('/api/v1/login', [
            'username' => $admin->username,
            'password' => 'password',
        ]);

        $login->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['token', 'token_type', 'user' => ['id', 'name', 'username', 'email', 'role']],
            ]);

        $token = $login->json('data.token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/me')
            ->assertStatus(200)
            ->assertJsonPath('data.username', $admin->username);
    }

    public function test_crud_produk_api_dan_otorisasi_role_berjalan_sesuai_kode_status(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->create();
        $kategori = Kategori::factory()->create();

        // Pelanggan dilarang menambah produk lewat API -> 403
        Sanctum::actingAs($pelanggan);
        $this->postJson('/api/v1/produk', [
            'kategori_id' => $kategori->id,
            'nama' => 'Produk Ilegal',
            'harga' => 10000,
            'stok' => 5,
        ])->assertStatus(403)->assertJson(['success' => false]);

        // Admin menambah produk dengan validasi gagal -> 422
        Sanctum::actingAs($admin);
        $this->postJson('/api/v1/produk', ['nama' => ''])
            ->assertStatus(422)
            ->assertJsonStructure(['success', 'message', 'errors']);

        // Admin menambah produk valid -> 201
        $create = $this->postJson('/api/v1/produk', [
            'kategori_id' => $kategori->id,
            'nama' => 'Teh Melati UMKM',
            'harga' => 12000,
            'stok' => 30,
        ]);
        $create->assertStatus(201)->assertJsonPath('data.nama', 'Teh Melati UMKM');
        $id = $create->json('data.id');

        // Daftar & detail produk -> 200
        $this->getJson('/api/v1/produk?q=Melati')
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/v1/produk/'.$id)->assertStatus(200);
        $this->getJson('/api/v1/produk/999999')->assertStatus(404);

        // Update & Delete -> 200
        $this->putJson('/api/v1/produk/'.$id, [
            'kategori_id' => $kategori->id,
            'nama' => 'Teh Melati Premium',
            'harga' => 15000,
            'stok' => 25,
        ])->assertStatus(200)->assertJsonPath('data.harga', 15000);

        $this->deleteJson('/api/v1/produk/'.$id)->assertStatus(200);
    }

    public function test_endpoint_checkout_api_menjalankan_aturan_bisnis_dengan_benar(): void
    {
        $user = User::factory()->create();
        Pelanggan::factory()->create(['user_id' => $user->id]);
        $kategori = Kategori::factory()->create();
        $produk = Produk::factory()->create(['kategori_id' => $kategori->id, 'harga' => 20000, 'stok' => 4]);

        Sanctum::actingAs($user);

        // Stok kurang -> 422
        $this->postJson('/api/v1/checkout', [
            'alamat_pengiriman' => 'Jl. Raya Pamulang',
            'items' => [['produk_id' => $produk->id, 'jumlah' => 10]],
        ])->assertStatus(422)->assertJson(['success' => false]);

        $this->assertSame(4, $produk->fresh()->stok);

        // Checkout valid -> 201 & total dihitung server (3 * 20000 = 60000)
        $this->postJson('/api/v1/checkout', [
            'alamat_pengiriman' => 'Jl. Raya Pamulang',
            'items' => [['produk_id' => $produk->id, 'jumlah' => 3]],
        ])->assertStatus(201)
            ->assertJsonPath('data.total', 60000);

        $this->assertSame(1, $produk->fresh()->stok);
    }
}
