<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProdukRequest;
use App\Http\Resources\ApiCollection;
use App\Http\Resources\ProdukResource;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProdukApiController extends Controller
{
    public function index(Request $request): ApiCollection
    {
        $q = $request->string('q')->trim()->toString();
        $kategoriId = $request->integer('kategori_id');
        $perPage = min(max($request->integer('per_page', 10), 1), 50);

        $produk = Produk::query()
            ->with('kategori')
            ->cari($q)
            ->when($kategoriId > 0, fn ($query) => $query->where('kategori_id', $kategoriId))
            ->when($request->has('aktif'), fn ($query) => $query->where('aktif', $request->boolean('aktif')))
            ->latest()
            ->paginate($perPage);

        return new ApiCollection($produk, ProdukResource::class, 'Daftar produk berhasil diambil.');
    }

    public function show(Produk $produk): JsonResponse
    {
        $produk->load('kategori');

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil.',
            'data' => new ProdukResource($produk),
        ], 200);
    }

    public function store(ProdukRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['nama']);
        $data['aktif'] = $request->has('aktif') ? $request->boolean('aktif') : true;

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanFoto($request->file('foto'));
        }

        $produk = Produk::create($data)->load('kategori');

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan.',
            'data' => new ProdukResource($produk),
        ], 201);
    }

    public function update(ProdukRequest $request, Produk $produk): JsonResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['nama'], $produk->id);
        $data['aktif'] = $request->has('aktif') ? $request->boolean('aktif') : $produk->aktif;

        if ($request->hasFile('foto')) {
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }
            $data['foto'] = $this->simpanFoto($request->file('foto'));
        }

        $produk->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui.',
            'data' => new ProdukResource($produk->load('kategori')),
        ], 200);
    }

    public function destroy(Produk $produk): JsonResponse
    {
        if ($produk->detailPesanan()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak dapat dihapus karena sudah tercatat pada pesanan.',
                'data' => null,
            ], 422);
        }

        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus.',
            'data' => null,
        ], 200);
    }

    private function simpanFoto(UploadedFile $file): string
    {
        $namaUnik = Str::uuid()->toString().'.'.$file->extension();

        return $file->storeAs('produk', $namaUnik, 'public');
    }

    private function uniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug($nama) ?: 'produk';
        $slug = $base;
        $i = 1;

        while (
            Produk::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
