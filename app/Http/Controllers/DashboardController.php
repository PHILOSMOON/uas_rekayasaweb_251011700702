<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        Gate::authorize('kelola-toko');

        $ringkasan = [
            'total_kategori' => Kategori::count(),
            'total_produk' => Produk::count(),
            'total_pesanan' => Pesanan::count(),
            'pesanan_menunggu' => Pesanan::where('status', 'menunggu')->count(),
            'omzet_selesai' => (int) Pesanan::where('status', '!=', 'batal')->sum('total'),
        ];

        $pesananTerbaru = Pesanan::query()
            ->with(['pelanggan.user', 'detail.produk'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('ringkasan', 'pesananTerbaru'));
    }

    public function pelanggan(Request $request): View
    {
        $pelanggan = $request->user()->pelanggan;

        $pesananSaya = $pelanggan
            ? Pesanan::query()
                ->with(['detail.produk'])
                ->where('pelanggan_id', $pelanggan->id)
                ->latest()
                ->take(5)
                ->get()
            : collect();

        $totalPesanan = $pelanggan
            ? Pesanan::where('pelanggan_id', $pelanggan->id)->count()
            : 0;

        $totalBelanja = $pelanggan
            ? (int) Pesanan::where('pelanggan_id', $pelanggan->id)->where('status', '!=', 'batal')->sum('total')
            : 0;

        return view('pelanggan.dashboard', compact('pesananSaya', 'totalPesanan', 'totalBelanja'));
    }
}
