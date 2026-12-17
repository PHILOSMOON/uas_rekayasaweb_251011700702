<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_registrasi_membuat_role_pelanggan_dan_mengabaikan_injeksi_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'username' => 'budi_santoso',
            'email' => 'budi@example.com',
            'password' => 'Rahasia123',
            'password_confirmation' => 'Rahasia123',
            'role' => 'admin', // upaya privilege escalation harus diabaikan
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'budi_santoso',
            'email' => 'budi@example.com',
            'role' => 'pelanggan',
        ]);
        $this->assertDatabaseCount('pelanggan', 1);
    }

    public function test_login_mengarahkan_pengguna_sesuai_role(): void
    {
        User::factory()->admin()->create([
            'username' => 'Marchel',
            'password' => 'Ardhiansyah737',
        ]);
        User::factory()->create([
            'username' => 'pelanggan',
        ]);

        $this->post('/login', ['username' => 'Marchel', 'password' => 'Ardhiansyah737'])
            ->assertRedirect(route('admin.dashboard'));

        $this->post('/logout')->assertRedirect(route('login'));

        $this->post('/login', ['username' => 'pelanggan', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
    }

    public function test_otorisasi_role_dan_policy_menolak_akses_tidak_sah_dengan_403(): void
    {
        $admin = User::factory()->admin()->create();
        $pelangganA = User::factory()->create();
        $profilA = Pelanggan::factory()->create(['user_id' => $pelangganA->id]);
        $pelangganB = User::factory()->create();
        $profilB = Pelanggan::factory()->create(['user_id' => $pelangganB->id]);

        $pesananB = Pesanan::create([
            'kode' => 'INV-TEST-001',
            'pelanggan_id' => $profilB->id,
            'total' => 20000,
            'status' => 'menunggu',
            'alamat_pengiriman' => 'Jl. Mawar No. 1',
        ]);

        // Pelanggan mencoba masuk area admin -> 403
        $this->actingAs($pelangganA)->get('/admin/produk')->assertStatus(403);

        // Admin mencoba masuk dashboard pelanggan -> 403
        $this->actingAs($admin)->get('/dashboard')->assertStatus(403);

        // Pelanggan A mencoba melihat pesanan milik Pelanggan B -> 403 (PesananPolicy)
        $this->actingAs($pelangganA)->get(route('pesanan.show', $pesananB))->assertStatus(403);

        // Pelanggan A boleh melihat halaman buat pesanan
        $this->actingAs($pelangganA)->get(route('pesanan.create'))->assertStatus(200);
        $this->assertNotNull($profilA);
    }

    public function test_rate_limiting_login_membatasi_percobaan_brute_force(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['username' => $user->username, 'password' => 'salah-terus'])
                ->assertSessionHasErrors('username');
        }

        // Percobaan ke-6 dalam 1 menit harus diblokir (429 Too Many Requests)
        $this->post('/login', ['username' => $user->username, 'password' => 'salah-terus'])
            ->assertStatus(429);
    }

    public function test_output_blade_melakukan_escaping_terhadap_payload_xss(): void
    {
        $kategori = Kategori::factory()->create();
        Produk::factory()->create([
            'kategori_id' => $kategori->id,
            'nama' => '<script>alert("xss")</script>',
            'aktif' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('<script>alert("xss")</script>', false);
        $response->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }
}
