@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <div class="tl-kicker-bar" aria-hidden="true"></div>
        <h1 class="h2 mb-1">Dashboard Admin</h1>
        <p class="text-muted mb-0">Ringkasan kategori, stok produk UMKM, dan pesanan pelanggan.</p>
    </div>
    <button id="btn-refresh-api" type="button" class="btn btn-outline-success btn-sm">Segarkan Data</button>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Total Kategori</div>
                <div class="fs-3 fw-bold mt-1">{{ $ringkasan['total_kategori'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Total Produk</div>
                <div class="fs-3 fw-bold mt-1">{{ $ringkasan['total_produk'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100" style="border-left: 3px solid var(--tl-accent);">
            <div class="card-body">
                <div class="text-muted small">Pesanan Menunggu</div>
                <div class="fs-3 fw-bold mt-1" style="color: var(--tl-accent-ink);">{{ $ringkasan['pesanan_menunggu'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100" style="border-left: 3px solid var(--tl-brand);">
            <div class="card-body">
                <div class="text-muted small">Total Omzet Selesai</div>
                <div class="fs-4 fw-bold text-success mt-1">Rp {{ number_format($ringkasan['omzet_selesai'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Pesanan Masuk Terbaru</span>
        <span id="api-loading" class="text-muted small d-none" aria-live="polite">
            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Memuat pesanan...
        </span>
    </div>
    <div id="api-error" class="alert alert-danger m-3 d-none" role="alert"></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="api-pesanan-body">
                <tr><td colspan="5" class="text-center text-muted py-3">Memuat daftar pesanan...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Stok &amp; Produk Terbaru</span>
        <span id="api-produk-loading" class="text-muted small d-none" aria-live="polite">
            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Memuat produk...
        </span>
    </div>
    <div id="api-produk-error" class="alert alert-danger m-3 d-none" role="alert"></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody id="api-produk-body">
                <tr><td colspan="4" class="text-center text-muted py-3">Memuat daftar produk...</td></tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };

    function buatSel(teks) {
        const td = document.createElement('td');
        td.textContent = teks;
        return td;
    }

    function kelasStatus(status) {
        if (status === 'selesai') return 'tl-status tl-status-success';
        if (status === 'menunggu') return 'tl-status tl-status-accent';
        if (status === 'batal') return 'tl-status tl-status-danger';
        return 'tl-status tl-status-neutral';
    }

    async function muatPesanan() {
        const loading = document.getElementById('api-loading');
        const errBox = document.getElementById('api-error');
        const tbody = document.getElementById('api-pesanan-body');

        loading.classList.remove('d-none');
        errBox.classList.add('d-none');

        try {
            const res = await fetch('/api/v1/pesanan?per_page=5', { headers, credentials: 'same-origin' });
            const json = await res.json();
            if (!res.ok || !json.success) {
                throw new Error(json.message || 'Gagal memuat data pesanan.');
            }

            tbody.replaceChildren();
            if (json.data.length === 0) {
                const tr = document.createElement('tr');
                const td = buatSel('Belum ada pesanan masuk.');
                td.colSpan = 5;
                td.className = 'text-center text-muted py-3';
                tr.appendChild(td);
                tbody.appendChild(tr);
                return;
            }

            json.data.forEach(p => {
                const tr = document.createElement('tr');
                tr.appendChild(buatSel(p.kode));
                tr.appendChild(buatSel(p.pelanggan_nama || '-'));
                tr.appendChild(buatSel((p.items ? p.items.length : 0) + ' produk'));
                tr.appendChild(buatSel('Rp ' + Number(p.total).toLocaleString('id-ID')));
                const tdStatus = document.createElement('td');
                const badge = document.createElement('span');
                badge.className = kelasStatus(p.status);
                badge.textContent = p.status;
                tdStatus.appendChild(badge);
                tr.appendChild(tdStatus);
                tbody.appendChild(tr);
            });
        } catch (err) {
            errBox.textContent = 'Gagal memuat daftar pesanan: ' + err.message;
            errBox.classList.remove('d-none');
        } finally {
            loading.classList.add('d-none');
        }
    }

    async function muatProduk() {
        const loading = document.getElementById('api-produk-loading');
        const errBox = document.getElementById('api-produk-error');
        const tbody = document.getElementById('api-produk-body');

        loading.classList.remove('d-none');
        errBox.classList.add('d-none');

        try {
            const res = await fetch('/api/v1/produk?per_page=5', { headers, credentials: 'same-origin' });
            const json = await res.json();
            if (!res.ok || !json.success) {
                throw new Error(json.message || 'Gagal memuat data produk.');
            }

            tbody.replaceChildren();
            if (json.data.length === 0) {
                const tr = document.createElement('tr');
                const td = buatSel('Belum ada produk terdaftar.');
                td.colSpan = 4;
                td.className = 'text-center text-muted py-3';
                tr.appendChild(td);
                tbody.appendChild(tr);
                return;
            }

            json.data.forEach(item => {
                const tr = document.createElement('tr');
                tr.appendChild(buatSel(item.nama));
                tr.appendChild(buatSel(item.kategori?.nama || '-'));
                tr.appendChild(buatSel('Rp ' + Number(item.harga).toLocaleString('id-ID')));
                tr.appendChild(buatSel(String(item.stok)));
                tbody.appendChild(tr);
            });
        } catch (err) {
            errBox.textContent = 'Gagal memuat daftar produk: ' + err.message;
            errBox.classList.remove('d-none');
        } finally {
            loading.classList.add('d-none');
        }
    }

    function muatSemua() {
        muatPesanan();
        muatProduk();
    }

    document.getElementById('btn-refresh-api').addEventListener('click', muatSemua);
    muatSemua();
});
</script>
@endpush
@endsection
