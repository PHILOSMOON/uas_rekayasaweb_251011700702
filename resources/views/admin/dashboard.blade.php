@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Dashboard Admin</h2>
        <p class="text-muted mb-0">Kelola kategori, produk UMKM, dan pesanan pelanggan TokoLokal.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted small">Total Kategori</div>
                <div class="fs-3 fw-bold">{{ $ringkasan['total_kategori'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted small">Total Produk</div>
                <div class="fs-3 fw-bold">{{ $ringkasan['total_produk'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted small">Pesanan Menunggu</div>
                <div class="fs-3 fw-bold text-warning">{{ $ringkasan['pesanan_menunggu'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted small">Total Omzet</div>
                <div class="fs-4 fw-bold text-success">Rp {{ number_format($ringkasan['omzet_selesai'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Pesanan Terbaru</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesananTerbaru as $p)
                    <tr>
                        <td>{{ $p->kode }}</td>
                        <td>{{ $p->pelanggan?->user?->name ?? '-' }}</td>
                        <td>{{ $p->detail->count() }} produk</td>
                        <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary">{{ $p->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
