@extends('layouts.app')
@section('title', 'Detail Kategori')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <div class="tl-kicker-bar" aria-hidden="true"></div>
        <h1 class="h2 mb-0">Detail Kategori: {{ $kategori->nama }}</h1>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-outline-primary">Ubah</a>
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <p class="mb-1"><strong>Slug:</strong> {{ $kategori->slug }}</p>
        <p class="mb-0"><strong>Deskripsi:</strong> {{ $kategori->deskripsi ?: '-' }}</p>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Produk dalam Kategori Ini ({{ $kategori->produk->count() }})</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori->produk as $p)
                    <tr>
                        <td><a href="{{ route('admin.produk.show', $p) }}" class="text-success fw-semibold text-decoration-none">{{ $p->nama }}</a></td>
                        <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td>{{ $p->stok }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-3">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
