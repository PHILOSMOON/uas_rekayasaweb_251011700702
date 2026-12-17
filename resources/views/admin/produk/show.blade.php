@extends('layouts.app')
@section('title', 'Detail Produk')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <div class="tl-kicker-bar" aria-hidden="true"></div>
        <h1 class="h2 mb-0">Detail Produk</h1>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-outline-primary">Ubah</a>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="card">
    <div class="row g-0">
        <div class="col-md-4 d-flex align-items-center justify-content-center p-3" style="background-color: var(--tl-surface-alt);">
            @if ($produk->foto_url)
                <img src="{{ $produk->foto_url }}" alt="{{ $produk->nama }}" width="320" height="240" class="img-fluid rounded" style="max-height: 260px; object-fit: cover;">
            @else
                <span class="text-muted">Belum ada foto produk</span>
            @endif
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <span class="tl-cat-tag mb-2">{{ $produk->kategori?->nama ?? '-' }}</span>
                <h2 class="h3">{{ $produk->nama }}</h2>
                <p class="text-muted small">Slug: {{ $produk->slug }}</p>
                <p class="h4 text-success mb-3">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                <p class="mb-1"><strong>Stok tersedia:</strong> {{ $produk->stok }}</p>
                <p class="mb-2"><strong>Status:</strong> <span class="tl-status {{ $produk->aktif ? 'tl-status-success' : 'tl-status-neutral' }}">{{ $produk->aktif ? 'Aktif' : 'Nonaktif' }}</span></p>
                <p class="mb-0"><strong>Deskripsi:</strong><br>{{ $produk->deskripsi ?: '-' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
