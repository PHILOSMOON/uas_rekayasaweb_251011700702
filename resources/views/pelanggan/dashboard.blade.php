@extends('layouts.app')
@section('title', 'Dashboard Pelanggan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <div class="tl-kicker-bar" aria-hidden="true"></div>
        <h1 class="h2 mb-1">Dashboard Pelanggan</h1>
        <p class="text-muted mb-0">Halo, {{ auth()->user()->name }}. Pantau pesanan dan belanjaan Anda di sini.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button id="btn-refresh-api" type="button" class="btn btn-outline-success">Segarkan Riwayat</button>
        <a href="{{ route('pesanan.create') }}" class="btn btn-success">+ Buat Pesanan Baru</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Total Pesanan Saya</div>
                <div class="fs-3 fw-bold mt-1">{{ $totalPesanan }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100" style="border-left: 3px solid var(--tl-brand);">
            <div class="card-body">
                <div class="text-muted small">Total Belanja Aktif</div>
                <div class="fs-3 fw-bold text-success mt-1">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Riwayat Pesanan Saya</span>
        <span id="api-loading" class="text-muted small d-none" aria-live="polite">
            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Memuat riwayat...
        </span>
    </div>
    <div id="api-error" class="alert alert-danger m-3 d-none" role="alert"></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Jumlah Item</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="api-pesanan-body">
                <tr><td colspan="4" class="text-center text-muted py-3">Memuat riwayat pesanan...</td></tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const loading = document.getElementById('api-loading');
    const errBox = document.getElementById('api-error');
    const tbody = document.getElementById('api-pesanan-body');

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
        loading.classList.remove('d-none');
        errBox.classList.add('d-none');

        try {
            const res = await fetch('/api/v1/pesanan?per_page=5', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            const json = await res.json();
            if (!res.ok || !json.success) {
                throw new Error(json.message || 'Gagal memuat riwayat pesanan.');
            }

            tbody.replaceChildren();
            if (json.data.length === 0) {
                const tr = document.createElement('tr');
                const td = buatSel('Belum ada pesanan.');
                td.colSpan = 4;
                td.className = 'text-center text-muted py-3';
                tr.appendChild(td);
                tbody.appendChild(tr);
                return;
            }

            json.data.forEach(p => {
                const tr = document.createElement('tr');
                tr.appendChild(buatSel(p.kode));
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
            errBox.textContent = 'Gagal memuat riwayat pesanan: ' + err.message;
            errBox.classList.remove('d-none');
        } finally {
            loading.classList.add('d-none');
        }
    }

    document.getElementById('btn-refresh-api').addEventListener('click', muatPesanan);
    muatPesanan();
});
</script>
@endpush
@endsection
