@extends('layouts.app')
@section('title', 'Katalog Produk UMKM')

@section('content')
<section class="tl-showcase-head mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <div class="tl-kicker-bar" aria-hidden="true"></div>
            <h1 class="h2 mb-1">Etalase TokoLokal</h1>
            <p class="text-muted mb-0">Pilihan camilan, kopi nusantara, kriya, dan hasil tani langsung dari pelaku UMKM Indonesia.</p>
        </div>
        @auth
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="btn btn-success">Buka Dashboard Admin</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-success">Buka Dashboard Saya</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-success">Masuk untuk Memesan</a>
        @endauth
    </div>
</section>

<section class="card p-3 mb-4" aria-label="Pencarian produk">
    <form method="GET" action="{{ route('home') }}" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="search-q" class="form-label small fw-semibold mb-1">Cari Produk</label>
            <input type="text" id="search-q" name="q" value="{{ $search }}" class="form-control" placeholder="Ketik nama produk...">
        </div>
        <div class="col-md-4">
            <label for="filter-kategori" class="form-label small fw-semibold mb-1">Kategori</label>
            <select id="filter-kategori" name="kategori_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($kategori as $kat)
                    <option value="{{ $kat->id }}" @selected($kategoriId === $kat->id)>{{ $kat->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-success flex-fill">Cari</button>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Atur Ulang</a>
        </div>
    </form>
</section>

@if ($produk->isEmpty())
    <div class="card p-4 text-center">
        <p class="mb-2 fw-semibold">Produk yang Anda cari tidak ditemukan.</p>
        <p class="text-muted small mb-3">Coba kata kunci lain atau tampilkan semua kategori yang tersedia.</p>
        <div>
            <a href="{{ route('home') }}" class="btn btn-outline-success btn-sm">Tampilkan Semua Produk</a>
        </div>
    </div>
@else
    <div class="row g-3">
        @foreach ($produk as $item)
            <div class="col-sm-6 col-lg-4">
                <article class="card h-100 tl-product-card {{ $item->stok <= 0 ? 'tl-product-out' : '' }}">
                    @if ($item->foto_url)
                        <img
                            src="{{ $item->foto_url }}"
                            alt="{{ $item->nama }}"
                            width="400"
                            height="200"
                            class="tl-product-img"
                            @if ($loop->index < 3) fetchpriority="high" @else loading="lazy" @endif
                            decoding="async">
                    @else
                        <div class="tl-product-empty">Belum ada foto</div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <span class="tl-cat-tag">{{ $item->kategori?->nama ?? 'Umum' }}</span>
                            @if ($item->stok <= 0)
                                <span class="tl-status tl-status-danger">Stok Habis</span>
                            @endif
                        </div>
                        <h2 class="h5 card-title mb-2">{{ $item->nama }}</h2>
                        <p class="card-text text-muted small flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}</p>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <strong class="text-success fs-6">Rp {{ number_format($item->harga, 0, ',', '.') }}</strong>
                            <span class="small {{ $item->stok > 0 ? 'text-muted' : 'text-danger fw-semibold' }}">
                                {{ $item->stok > 0 ? 'Stok: ' . $item->stok : 'Habis' }}
                            </span>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $produk->links() }}
    </div>
@endif
@endsection
