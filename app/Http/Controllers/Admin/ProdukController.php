<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProdukRequest;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();
        $kategoriId = $request->integer('kategori_id');

        $produk = Produk::query()
            ->with('kategori')
            ->cari($q)
            ->when($kategoriId > 0, fn ($query) => $query->where('kategori_id', $kategoriId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $kategori = Kategori::query()->orderBy('nama')->get();

        return view('admin.produk.index', compact('produk', 'kategori', 'q', 'kategoriId'));
    }

    public function create(): View
    {
        $kategori = Kategori::query()->orderBy('nama')->get();

        return view('admin.produk.create', compact('kategori'));
    }

    public function store(ProdukRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['nama']);
        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanFoto($request->file('foto'));
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk): View
    {
        $produk->load('kategori');

        return view('admin.produk.show', compact('produk'));
    }

    public function edit(Produk $produk): View
    {
        $kategori = Kategori::query()->orderBy('nama')->get();

        return view('admin.produk.edit', compact('produk', 'kategori'));
    }

    public function update(ProdukRequest $request, Produk $produk): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['nama'], $produk->id);
        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('foto')) {
            // Hapus foto lama agar tidak menumpuk di storage
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }
            $data['foto'] = $this->simpanFoto($request->file('foto'));
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        if ($produk->detailPesanan()->exists()) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah tercatat pada riwayat pesanan.');
        }

        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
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
