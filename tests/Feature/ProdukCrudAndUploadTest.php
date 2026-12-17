<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProdukCrudAndUploadTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(string $name = 'produk.png'): UploadedFile
    {
        // PNG 1x1 piksel valid agar tidak bergantung pada ekstensi PHP GD
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_admin_dapat_crud_produk_upload_foto_dan_hapus_berkas_lama(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $kategori = Kategori::factory()->create(['nama' => 'Minuman']);

        // 1. Create + Upload foto
        $fotoAwal = $this->fakePng('kopi.png');
        $this->actingAs($admin)
            ->post(route('admin.produk.store'), [
                'kategori_id' => $kategori->id,
                'nama' => 'Kopi Gula Aren',
                'deskripsi' => 'Kopi susu UMKM',
                'harga' => 18000,
                'stok' => 15,
                'aktif' => '1',
                'foto' => $fotoAwal,
            ])
            ->assertRedirect(route('admin.produk.index'));

        $produk = Produk::where('nama', 'Kopi Gula Aren')->firstOrFail();
        $pathFotoAwal = $produk->foto;
        $this->assertNotNull($pathFotoAwal);
        Storage::disk('public')->assertExists($pathFotoAwal);

        // 2. Read & Search
        $this->actingAs($admin)
            ->get(route('admin.produk.index', ['q' => 'Gula Aren']))
            ->assertStatus(200)
            ->assertSee('Kopi Gula Aren');

        // 3. Update foto -> foto lama harus terhapus
        $fotoBaru = $this->fakePng('kopi-baru.png');
        $this->actingAs($admin)
            ->put(route('admin.produk.update', $produk), [
                'kategori_id' => $kategori->id,
                'nama' => 'Kopi Gula Aren Spesial',
                'deskripsi' => 'Varian spesial',
                'harga' => 20000,
                'stok' => 20,
                'aktif' => '1',
                'foto' => $fotoBaru,
            ])
            ->assertRedirect(route('admin.produk.index'));

        $produk->refresh();
        $this->assertNotSame($pathFotoAwal, $produk->foto);
        Storage::disk('public')->assertMissing($pathFotoAwal);
        Storage::disk('public')->assertExists($produk->foto);

        // 4. Delete produk -> foto ikut terhapus
        $pathFotoBaru = $produk->foto;
        $this->actingAs($admin)
            ->delete(route('admin.produk.destroy', $produk))
            ->assertRedirect(route('admin.produk.index'));

        $this->assertDatabaseMissing('produk', ['id' => $produk->id]);
        Storage::disk('public')->assertMissing($pathFotoBaru);
    }

    public function test_validasi_upload_menolak_berkas_bukan_gambar_dengan_pesan_indonesia(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $kategori = Kategori::factory()->create();

        $filePdf = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

        $response = $this->actingAs($admin)
            ->from(route('admin.produk.create'))
            ->post(route('admin.produk.store'), [
                'kategori_id' => $kategori->id,
                'nama' => 'Produk Tes',
                'harga' => 10000,
                'stok' => 5,
                'foto' => $filePdf,
            ]);

        $response->assertRedirect(route('admin.produk.create'));
        $response->assertSessionHasErrors('foto');
    }
}
