@extends('layouts.app')
@section('title', 'Detail Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Detail Kategori: {{ $kategori->nama }}</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-outline-primary">Ubah</a>
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <p class="mb-1"><strong>Slug:</strong> {{ $kategori->slug }}</p>
        <p class="mb-0"><strong>Deskripsi:</strong> {{ $kategori->deskripsi ?: '-' }}</p>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Produk dalam Kategori Ini ({{ $kategori->produk->count() }})</div>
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
                        <td><a href="{{ route('admin.produk.show', $p) }}">{{ $p->nama }}</a></td>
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
