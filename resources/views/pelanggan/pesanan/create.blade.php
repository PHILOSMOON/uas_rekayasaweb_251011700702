@extends('layouts.app')
@section('title', 'Buat Pesanan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <div class="tl-kicker-bar" aria-hidden="true"></div>
        <h1 class="h2 mb-0">Buat Pesanan</h1>
    </div>
    <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="alert alert-light border small mb-3" style="border-left: 3px solid var(--tl-brand) !important;">
    Total harga dihitung otomatis sesuai harga resmi toko saat pesanan dikirim, dan stok produk langsung diperbarui.
</div>

<form method="POST" action="{{ route('pesanan.store') }}" class="card">
    @csrf
    <div class="card-body">
        <h2 class="h5 mb-3">Pilih Produk</h2>
        <div id="items-wrapper" class="d-flex flex-column gap-2 mb-3">
            @php
                $oldItems = old('items', [['produk_id' => '', 'jumlah' => 1]]);
            @endphp
            @foreach ($oldItems as $idx => $oldItem)
                <div class="row g-2 align-items-end item-row">
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold" for="produk-{{ $idx }}">Produk</label>
                        <select id="produk-{{ $idx }}" name="items[{{ $idx }}][produk_id]" class="form-select produk-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($produk as $p)
                                <option value="{{ $p->id }}" data-harga="{{ $p->harga }}" @selected((int) ($oldItem['produk_id'] ?? 0) === $p->id)>
                                    {{ $p->nama }} (Rp {{ number_format($p->harga, 0, ',', '.') }} | Stok: {{ $p->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold" for="jumlah-{{ $idx }}">Jumlah</label>
                        <input id="jumlah-{{ $idx }}" type="number" name="items[{{ $idx }}][jumlah]" min="1" value="{{ $oldItem['jumlah'] ?? 1 }}" class="form-control jumlah-input" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger w-100 hapus-baris" @disabled(count($oldItems) <= 1)>Hapus</button>
                    </div>
                </div>
            @endforeach
        </div>

        <button type="button" id="tambah-baris" class="btn btn-sm btn-outline-success mb-4">+ Tambah Produk Lain</button>

        <div class="mb-3">
            <label class="form-label fw-semibold" for="alamat_pengiriman">Alamat Pengiriman</label>
            <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="2" class="form-control @error('alamat_pengiriman') is-invalid @enderror" required>{{ old('alamat_pengiriman', $pelanggan->alamat) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold" for="catatan">Catatan untuk Penjual (opsional)</label>
            <input type="text" id="catatan" name="catatan" value="{{ old('catatan') }}" class="form-control @error('catatan') is-invalid @enderror">
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-top pt-3">
            <div>
                <span class="text-muted">Perkiraan Total:</span>
                <strong id="estimasi-total" class="fs-5 text-success ms-1">Rp 0</strong>
            </div>
            <button type="submit" class="btn btn-success">Kirim Pesanan</button>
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

    function sinkronTombolHapus() {
        const rows = wrapper.querySelectorAll('.item-row');
        const disable = rows.length <= 1;
        rows.forEach(row => {
            const btn = row.querySelector('.hapus-baris');
            btn.disabled = disable;
            btn.setAttribute('aria-disabled', disable ? 'true' : 'false');
        });
    }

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
        const sel = clone.querySelector('.produk-select');
        const qty = clone.querySelector('.jumlah-input');
        const labels = clone.querySelectorAll('label');

        sel.id = `produk-${nextIndex}`;
        sel.name = `items[${nextIndex}][produk_id]`;
        sel.value = '';
        if (labels[0]) labels[0].setAttribute('for', sel.id);

        qty.id = `jumlah-${nextIndex}`;
        qty.name = `items[${nextIndex}][jumlah]`;
        qty.value = 1;
        if (labels[1]) labels[1].setAttribute('for', qty.id);

        nextIndex++;
        wrapper.appendChild(clone);
        sinkronTombolHapus();
        hitungEstimasi();
        sel.focus();
    });

    wrapper.addEventListener('click', e => {
        if (e.target.classList.contains('hapus-baris') && wrapper.querySelectorAll('.item-row').length > 1) {
            e.target.closest('.item-row').remove();
            sinkronTombolHapus();
            hitungEstimasi();
        }
    });

    wrapper.addEventListener('change', hitungEstimasi);
    wrapper.addEventListener('input', hitungEstimasi);
    sinkronTombolHapus();
    hitungEstimasi();
});
</script>
@endpush
@endsection
