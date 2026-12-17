<?php

namespace App\Http\Controllers\Pelanggan;

use App\Exceptions\StokTidakCukupException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $pelanggan = $this->pelangganUntuk($request);
        $q = $request->string('q')->trim()->toString();

        $pesanan = Pesanan::query()
            ->with(['detail.produk'])
            ->where('pelanggan_id', $pelanggan->id)
            ->when($q !== '', fn ($query) => $query->where('kode', 'like', '%'.$q.'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan.pesanan.index', compact('pesanan', 'q'));
    }

    public function create(Request $request): View
    {
        $pelanggan = $this->pelangganUntuk($request);
        $produk = Produk::query()
            ->with('kategori')
            ->where('aktif', true)
            ->where('stok', '>', 0)
            ->orderBy('nama')
            ->get();

        return view('pelanggan.pesanan.create', compact('pelanggan', 'produk'));
    }

    public function store(CheckoutRequest $request, CheckoutService $checkoutService): RedirectResponse
    {
        $pelanggan = $this->pelangganUntuk($request);
        $data = $request->validated();

        try {
            $pesanan = $checkoutService->checkout(
                $pelanggan,
                $data['items'],
                $data['alamat_pengiriman'],
                $data['catatan'] ?? null
            );
        } catch (StokTidakCukupException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('pesanan.show', $pesanan)
            ->with('success', 'Pesanan '.$pesanan->kode.' berhasil dibuat! Total dihitung di server: Rp '.number_format($pesanan->total, 0, ',', '.'));
    }

    public function show(Pesanan $pesanan): View
    {
        Gate::authorize('view', $pesanan);
        $pesanan->load(['pelanggan.user', 'detail.produk']);

        return view('pelanggan.pesanan.show', compact('pesanan'));
    }

    public function cancel(Pesanan $pesanan, CheckoutService $checkoutService): RedirectResponse
    {
        Gate::authorize('cancel', $pesanan);
        $checkoutService->batalkan($pesanan);

        return back()->with('success', 'Pesanan dibatalkan dan stok produk telah dikembalikan.');
    }

    private function pelangganUntuk(Request $request): Pelanggan
    {
        return Pelanggan::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['telepon' => null, 'alamat' => null]
        );
    }
}
