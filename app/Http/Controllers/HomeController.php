<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kategoriId = $request->integer('kategori_id');

        // Eager loading with('kategori') untuk mencegah N+1 query saat menampilkan katalog.
        $produk = Produk::query()
            ->with('kategori')
            ->where('aktif', true)
            ->cari($search)
            ->when($kategoriId > 0, fn ($q) => $q->where('kategori_id', $kategoriId))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $kategori = Kategori::query()->orderBy('nama')->get();

        return view('home', compact('produk', 'kategori', 'search', 'kategoriId'));
    }
}
