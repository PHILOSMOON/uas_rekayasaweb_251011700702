<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('kelola-toko');

        $q = $request->string('q')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $pesanan = Pesanan::query()
            ->with(['pelanggan.user', 'detail'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode', 'like', '%'.$q.'%')
                        ->orWhereHas('pelanggan.user', fn ($u) => $u->where('name', 'like', '%'.$q.'%'));
                });
            })
            ->when(in_array($status, Pesanan::STATUS, true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pesanan.index', compact('pesanan', 'q', 'status'));
    }

    public function show(Pesanan $pesanan): View
    {
        Gate::authorize('view', $pesanan);
        $pesanan->load(['pelanggan.user', 'detail.produk']);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan, CheckoutService $checkoutService): RedirectResponse
    {
        Gate::authorize('updateStatus', $pesanan);

        $validated = $request->validate([
            'status' => ['required', Rule::in(Pesanan::STATUS)],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status pesanan tidak valid.',
        ]);

        if ($validated['status'] === 'batal' && $pesanan->status !== 'batal') {
            $checkoutService->batalkan($pesanan);
        } else {
            $pesanan->update(['status' => $validated['status']]);
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
