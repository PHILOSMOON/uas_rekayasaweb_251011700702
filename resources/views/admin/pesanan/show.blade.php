@extends('layouts.app')
@section('title', 'Detail Pesanan '.$pesanan->kode)

@section('content')
@php
    $statusClass = match ($pesanan->status) {
        'selesai' => 'tl-status-success',
        'menunggu' => 'tl-status-accent',
        'batal' => 'tl-status-danger',
        default => 'tl-status-neutral',
    };
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <div class="tl-kicker-bar" aria-hidden="true"></div>
        <h1 class="h2 mb-0">Pesanan {{ $pesanan->kode }}</h1>
    </div>
    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5 card-title">Informasi Pengiriman</h2>
                <p class="mb-1"><strong>Pelanggan:</strong> {{ $pesanan->pelanggan?->user?->name ?? '-' }} ({{ $pesanan->pelanggan?->user?->email ?? '-' }})</p>
                <p class="mb-1"><strong>Telepon:</strong> {{ $pesanan->pelanggan?->telepon ?: '-' }}</p>
                <p class="mb-1"><strong>Alamat Pengiriman:</strong> {{ $pesanan->alamat_pengiriman }}</p>
                <p class="mb-0"><strong>Catatan:</strong> {{ $pesanan->catatan ?: '-' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5 card-title">Ubah Status Pesanan</h2>
                <p>Status saat ini: <span class="tl-status {{ $statusClass }}">{{ $pesanan->status }}</span></p>
                <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}">
                    @csrf
                    @method('PATCH')
                    <label for="status-pesanan" class="visually-hidden">Pilih status pesanan</label>
                    <div class="input-group">
                        <select id="status-pesanan" name="status" class="form-select">
                            @foreach (\App\Models\Pesanan::STATUS as $st)
                                <option value="{{ $st }}" @selected($pesanan->status === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                    <div class="form-text">Mengubah status menjadi <em>batal</em> otomatis mengembalikan stok produk.</div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Rincian Item Pesanan</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pesanan->detail as $d)
                    <tr>
                        <td>{{ $d->produk?->nama ?? '-' }}</td>
                        <td class="text-end">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $d->jumlah }}</td>
                        <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light fw-bold">
                    <td colspan="3" class="text-end">Total</td>
                    <td class="text-end text-success">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
