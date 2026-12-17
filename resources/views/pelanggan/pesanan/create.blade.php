@extends('layouts.app')
@section('title', 'Checkout Pesanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Buat Pesanan (Checkout)</h2>
    <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="alert alert-info small">
    Harga dan total pesanan dihitung otomatis di server berdasarkan data produk resmi menggunakan transaksi database. Stok akan langsung berkurang saat pesanan dibuat.
</div>

<form method="POST" action="{{ route('pesanan.store') }}" class="card shadow-sm">
    @csrf
    <div class="card-body">
        <h5 class="mb-3">Pilih Produk</h5>
        <div id="items-wrapper" class="d-flex flex-column gap-2 mb-3">
            @php
                $oldItems = old('items', [['produk_id' => '', 'jumlah' => 1]]);
            @endphp
            @foreach ($oldItems as $idx => $oldItem)
                <div class="row g-2 align-items-end item-row">
                    <div class="col-md-7">
                        <label class="form-label small">Produk</label>
                        <select name="items[{{ $idx }}][produk_id]" class="form-select produk-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($produk as $p)
                                <option value="{{ $p->id }}" data-harga="{{ $p->harga }}" @selected((int) ($oldItem['produk_id'] ?? 0) === $p->id)>
                                    {{ $p->nama }} (Rp {{ number_format($p->harga, 0, ',', '.') }} | Stok: {{ $p->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Jumlah</label>
                        <input type="number" name="items[{{ $idx }}][jumlah]" min="1" value="{{ $oldItem['jumlah'] ?? 1 }}" class="form-control jumlah-input" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger w-100 hapus-baris">Hapus</button>
                    </div>
                </div>
            @endforeach
        </div>

        <button type="button" id="tambah-baris" class="btn btn-sm btn-outline-success mb-4">+ Tambah Produk Lain</button>

        <div class="mb-3">
            <label class="form-label" for="alamat_pengiriman">Alamat Pengiriman</label>
            <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="2" class="form-control @error('alamat_pengiriman') is-invalid @enderror" required>{{ old('alamat_pengiriman', $pelanggan->alamat) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label" for="catatan">Catatan (opsional)</label>
            <input type="text" id="catatan" name="catatan" value="{{ old('catatan') }}" class="form-control @error('catatan') is-invalid @enderror">
        </div>

        <div class="d-flex justify-content-between align-items-center border-top pt-3">
            <div>
                <span class="text-muted">Perkiraan Total:</span>
                <strong id="estimasi-total" class="fs-5 text-success ms-1">Rp 0</strong>
            </div>
            <button class="btn btn-success">Checkout Sekarang</button>
        </div>
    </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const wrapper = document.getElementById('items-wrapper');
    const tambahBtn = document.getElementById('tambah-baris');
    const estimasiEl = document.getElementById('estimasi-total');
    let nextIndex = {{ count($oldItems) }};

    function hitungEstimasi() {
        let total = 0;
        wrapper.querySelectorAll('.item-row').forEach(row => {
            const select = row.querySelector('.produk-select');
            const qty = parseInt(row.querySelector('.jumlah-input').value || '0', 10);
            const harga = parseInt(select.selectedOptions[0]?.dataset.harga || '0', 10);
            if (qty > 0 && harga > 0) total += qty * harga;
        });
        estimasiEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    tambahBtn.addEventListener('click', () => {
        const first = wrapper.querySelector('.item-row');
        const clone = first.cloneNode(true);
        clone.querySelector('.produk-select').name = `items[${nextIndex}][produk_id]`;
        clone.querySelector('.produk-select').value = '';
        clone.querySelector('.jumlah-input').name = `items[${nextIndex}][jumlah]`;
        clone.querySelector('.jumlah-input').value = 1;
        nextIndex++;
        wrapper.appendChild(clone);
        hitungEstimasi();
    });

    wrapper.addEventListener('click', e => {
        if (e.target.classList.contains('hapus-baris') && wrapper.querySelectorAll('.item-row').length > 1) {
            e.target.closest('.item-row').remove();
            hitungEstimasi();
        }
    });

    wrapper.addEventListener('change', hitungEstimasi);
    wrapper.addEventListener('input', hitungEstimasi);
    hitungEstimasi();
});
</script>
@endpush
@endsection
