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
    <div class="d-flex flex-wrap gap-2">
        @can('cancel', $pesanan)
            <form method="POST" action="{{ route('pesanan.cancel', $pesanan) }}" onsubmit="return confirm('Batalkan pesanan ini? Stok produk akan dikembalikan.')">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline-danger">Batalkan Pesanan</button>
            </form>
        @endcan
        <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <p class="mb-1"><strong>Status:</strong> <span class="tl-status {{ $statusClass }}">{{ $pesanan->status }}</span></p>
        <p class="mb-1"><strong>Alamat Pengiriman:</strong> {{ $pesanan->alamat_pengiriman }}</p>
        <p class="mb-0"><strong>Catatan:</strong> {{ $pesanan->catatan ?: '-' }}</p>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Item Dipesan</div>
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
