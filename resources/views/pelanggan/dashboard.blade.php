@extends('layouts.app')
@section('title', 'Dashboard Pelanggan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Dashboard Pelanggan</h2>
        <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->name }}.</p>
    </div>
    <div class="d-flex gap-2">
        <button id="btn-refresh-api" type="button" class="btn btn-outline-success">Muat Ulang API</button>
        <a href="{{ route('pesanan.create') }}" class="btn btn-success">+ Buat Pesanan Baru</a>
    </div>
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

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Riwayat Pesanan Saya (Live via <code>/api/v1/pesanan</code>)</span>
        <span id="api-loading" class="text-muted small d-none">
            <span class="spinner-border spinner-border-sm me-1" role="status"></span>Memuat data...
        </span>
    </div>
    <div id="api-error" class="alert alert-danger m-3 d-none"></div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Jumlah Item</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="api-pesanan-body">
                <tr><td colspan="4" class="text-center text-muted py-3">Memuat dari API...</td></tr>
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
                badge.className = 'badge bg-secondary';
                badge.textContent = p.status;
                tdStatus.appendChild(badge);
                tr.appendChild(tdStatus);
                tbody.appendChild(tr);
            });
        } catch (err) {
            errBox.textContent = 'Galat API: ' + err.message;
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
