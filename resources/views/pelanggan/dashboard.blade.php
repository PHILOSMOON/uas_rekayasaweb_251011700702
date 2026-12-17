@extends('layouts.app')
@section('title', 'Dashboard Pelanggan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Dashboard Pelanggan</h2>
        <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->name }}.</p>
    </div>
    @if (Route::has('pesanan.create'))
        <a href="{{ route('pesanan.create') }}" class="btn btn-success">+ Buat Pesanan Baru</a>
    @endif
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted small">Total Pesanan Saya</div>
                <div class="fs-3 fw-bold">{{ $totalPesanan }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted small">Total Belanja Aktif</div>
                <div class="fs-3 fw-bold text-success">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Riwayat Pesanan Terbaru</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Jumlah Item</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesananSaya as $p)
                    <tr>
                        <td>{{ $p->kode }}</td>
                        <td>{{ $p->detail->count() }} produk</td>
                        <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary">{{ $p->status }}</span></td>
                        <td>{{ $p->created_at?->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
