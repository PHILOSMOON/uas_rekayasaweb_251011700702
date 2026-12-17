@extends('layouts.app')
@section('title', 'Katalog Produk UMKM')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="mb-1">Katalog TokoLokal</h2>
        <p class="text-muted mb-0">Belanja produk UMKM lokal berkualitas langsung dari pelaku usaha.</p>
    </div>
    @auth
        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="btn btn-success">Ke Dashboard Admin</a>
        @else
            <a href="{{ route('dashboard') }}" class="btn btn-success">Ke Dashboard Pelanggan</a>
        @endif
    @else
        <a href="{{ route('login') }}" class="btn btn-outline-success">Login untuk Memesan</a>
    @endauth
</div>

<form method="GET" action="{{ route('home') }}" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama produk...">
    </div>
    <div class="col-md-4">
        <select name="kategori_id" class="form-select">
            <option value="">-- Semua Kategori --</option>
            @foreach ($kategori as $kat)
                <option value="{{ $kat->id }}" @selected($kategoriId === $kat->id)>{{ $kat->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-success flex-fill">Cari</button>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

@if ($produk->isEmpty())
    <div class="alert alert-info">Belum ada produk yang sesuai dengan pencarian.</div>
@else
    <div class="row g-3">
        @foreach ($produk as $item)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    @if ($item->foto_url)
                        <img src="{{ $item->foto_url }}" alt="{{ $item->nama }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                    @else
                        <div class="bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center" style="height: 180px;">
                            Tanpa Foto
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-success-subtle text-success align-self-start mb-2">{{ $item->kategori?->nama ?? '-' }}</span>
                        <h5 class="card-title">{{ $item->nama }}</h5>
                        <p class="card-text text-muted small flex-grow-1">{{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <strong class="text-success">Rp {{ number_format($item->harga, 0, ',', '.') }}</strong>
                            <span class="small {{ $item->stok > 0 ? 'text-muted' : 'text-danger' }}">
                                Stok: {{ $item->stok }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $produk->links() }}
    </div>
@endif
@endsection
