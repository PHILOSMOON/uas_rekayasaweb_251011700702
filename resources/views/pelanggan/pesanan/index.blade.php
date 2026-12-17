@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <div class="tl-kicker-bar" aria-hidden="true"></div>
        <h1 class="h2 mb-0">Pesanan Saya</h1>
    </div>
    <a href="{{ route('pesanan.create') }}" class="btn btn-success">+ Buat Pesanan</a>
</div>

<form method="GET" action="{{ route('pesanan.index') }}" class="row g-2 align-items-end mb-3">
    <div class="col-md-5">
        <label for="cari-pesanan" class="visually-hidden">Cari kode pesanan</label>
        <input id="cari-pesanan" type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari kode pesanan...">
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-outline-success">Cari</button>
        <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanan as $p)
                    @php
                        $statusClass = match ($p->status) {
                            'selesai' => 'tl-status-success',
                            'menunggu' => 'tl-status-accent',
                            'batal' => 'tl-status-danger',
                            default => 'tl-status-neutral',
                        };
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $p->kode }}</td>
                        <td>{{ $p->detail->count() }} produk</td>
                        <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                        <td><span class="tl-status {{ $statusClass }}">{{ $p->status }}</span></td>
                        <td class="small text-muted">{{ $p->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="text-end tl-actions-cell">
                            <a href="{{ route('pesanan.show', $p) }}" class="btn btn-sm btn-outline-success">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Anda belum memiliki pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $pesanan->links() }}</div>
@endsection
