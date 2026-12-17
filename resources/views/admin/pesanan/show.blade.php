@extends('layouts.app')
@section('title', 'Detail Pesanan '.$pesanan->kode)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Pesanan {{ $pesanan->kode }}</h2>
    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Informasi Pengiriman</h5>
                <p class="mb-1"><strong>Pelanggan:</strong> {{ $pesanan->pelanggan?->user?->name ?? '-' }} ({{ $pesanan->pelanggan?->user?->email ?? '-' }})</p>
                <p class="mb-1"><strong>Telepon:</strong> {{ $pesanan->pelanggan?->telepon ?: '-' }}</p>
                <p class="mb-1"><strong>Alamat Pengiriman:</strong> {{ $pesanan->alamat_pengiriman }}</p>
                <p class="mb-0"><strong>Catatan:</strong> {{ $pesanan->catatan ?: '-' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Ubah Status Pesanan</h5>
                <p>Status saat ini: <span class="badge bg-info text-dark">{{ $pesanan->status }}</span></p>
                <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}">
                    @csrf
                    @method('PATCH')
                    <div class="input-group">
                        <select name="status" class="form-select">
                            @foreach (\App\Models\Pesanan::STATUS as $st)
                                <option value="{{ $st }}" @selected($pesanan->status === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-success">Simpan</button>
                    </div>
                    <div class="form-text">Mengubah status menjadi <em>batal</em> otomatis mengembalikan stok produk.</div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Rincian Item Pesanan</div>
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
                    <td colspan="3" class="text-end">Total (Dihitung Server)</td>
                    <td class="text-end text-success">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
