@extends('layouts.app')
@section('title', 'Detail Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Detail Produk</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-outline-primary">Ubah</a>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="row g-0">
        <div class="col-md-4 bg-light d-flex align-items-center justify-content-center p-3">
            @if ($produk->foto_url)
                <img src="{{ $produk->foto_url }}" alt="{{ $produk->nama }}" class="img-fluid rounded">
            @else
                <span class="text-muted">Belum ada foto produk</span>
            @endif
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <span class="badge bg-success-subtle text-success mb-2">{{ $produk->kategori?->nama ?? '-' }}</span>
                <h3>{{ $produk->nama }}</h3>
                <p class="text-muted small">Slug: {{ $produk->slug }}</p>
                <h4 class="text-success">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h4>
                <p><strong>Stok tersedia:</strong> {{ $produk->stok }}</p>
                <p><strong>Status:</strong> {{ $produk->aktif ? 'Aktif' : 'Nonaktif' }}</p>
                <p class="mb-0"><strong>Deskripsi:</strong><br>{{ $produk->deskripsi ?: '-' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
