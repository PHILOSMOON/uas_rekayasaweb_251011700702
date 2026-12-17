@extends('layouts.app')
@section('title', 'Kelola Pesanan')

@section('content')
<h2 class="mb-3">Daftar Pesanan Pelanggan</h2>

<form method="GET" action="{{ route('admin.pesanan.index') }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari kode pesanan atau nama pelanggan...">
    </div>
    <div class="col-md-4">
        <select name="status" class="form-select">
            <option value="">-- Semua Status --</option>
            @foreach (\App\Models\Pesanan::STATUS as $st)
                <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-outline-success">Filter</button>
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanan as $p)
                    <tr>
                        <td class="fw-semibold">{{ $p->kode }}</td>
                        <td>{{ $p->pelanggan?->user?->name ?? '-' }}</td>
                        <td>{{ $p->detail->count() }} produk</td>
                        <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary">{{ $p->status }}</span></td>
                        <td class="small text-muted">{{ $p->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.pesanan.show', $p) }}" class="btn btn-sm btn-outline-success">Detail &amp; Status</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $pesanan->links() }}</div>
@endsection
