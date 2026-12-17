@extends('layouts.app')
@section('title', 'Kelola Kategori')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <div class="tl-kicker-bar" aria-hidden="true"></div>
        <h1 class="h2 mb-0">Daftar Kategori</h1>
    </div>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-success">+ Tambah Kategori</a>
</div>

<form method="GET" action="{{ route('admin.kategori.index') }}" class="row g-2 align-items-end mb-3">
    <div class="col-md-5">
        <label for="admin-kategori-q" class="visually-hidden">Cari nama kategori</label>
        <input id="admin-kategori-q" type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama kategori...">
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-outline-success">Cari</button>
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th>Jumlah Produk</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $item)
                    <tr>
                        <td>{{ $kategori->firstItem() + $loop->index }}</td>
                        <td><a href="{{ route('admin.kategori.show', $item) }}" class="fw-semibold text-decoration-none text-success">{{ $item->nama }}</a></td>
                        <td class="text-muted small">{{ $item->slug }}</td>
                        <td><span class="tl-status tl-status-neutral">{{ $item->produk_count }}</span></td>
                        <td class="text-end tl-actions-cell">
                            <a href="{{ route('admin.kategori.show', $item) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            <a href="{{ route('admin.kategori.edit', $item) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form method="POST" action="{{ route('admin.kategori.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Data kategori tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $kategori->links() }}</div>
@endsection
