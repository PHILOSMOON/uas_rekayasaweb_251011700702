@extends('layouts.app')
@section('title', 'Kelola Produk')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <div class="tl-kicker-bar" aria-hidden="true"></div>
        <h1 class="h2 mb-0">Daftar Produk UMKM</h1>
    </div>
    <a href="{{ route('admin.produk.create') }}" class="btn btn-success">+ Tambah Produk</a>
</div>

<form method="GET" action="{{ route('admin.produk.index') }}" class="row g-2 align-items-end mb-3">
    <div class="col-md-5">
        <label for="admin-produk-q" class="visually-hidden">Cari nama produk</label>
        <input id="admin-produk-q" type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama produk...">
    </div>
    <div class="col-md-4">
        <label for="admin-produk-kat" class="visually-hidden">Filter kategori produk</label>
        <select id="admin-produk-kat" name="kategori_id" class="form-select">
            <option value="">-- Semua Kategori --</option>
            @foreach ($kategori as $kat)
                <option value="{{ $kat->id }}" @selected($kategoriId === $kat->id)>{{ $kat->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-outline-success">Cari</button>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produk as $item)
                    <tr>
                        <td>{{ $produk->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($item->foto_url)
                                <img src="{{ $item->foto_url }}" alt="{{ $item->nama }}" width="48" height="48" class="rounded" style="width: 48px; height: 48px; object-fit: cover;" loading="lazy" decoding="async">
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td><a href="{{ route('admin.produk.show', $item) }}" class="fw-semibold text-decoration-none text-success">{{ $item->nama }}</a></td>
                        <td>{{ $item->kategori?->nama ?? '-' }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->stok }}</td>
                        <td>
                            <span class="tl-status {{ $item->aktif ? 'tl-status-success' : 'tl-status-neutral' }}">
                                {{ $item->aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end tl-actions-cell">
                            <a href="{{ route('admin.produk.show', $item) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            <a href="{{ route('admin.produk.edit', $item) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form method="POST" action="{{ route('admin.produk.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Produk tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $produk->links() }}</div>
@endsection
