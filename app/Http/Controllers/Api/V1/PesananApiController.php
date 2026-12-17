<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\StokTidakCukupException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Resources\ApiCollection;
use App\Http\Resources\PesananResource;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PesananApiController extends Controller
{
    public function index(Request $request): ApiCollection
    {
        $user = $request->user();
        $status = $request->string('status')->trim()->toString();
        $perPage = min(max($request->integer('per_page', 10), 1), 50);

        $query = Pesanan::query()
            ->with(['pelanggan.user', 'detail.produk'])
            ->when(in_array($status, Pesanan::STATUS, true), fn ($q) => $q->where('status', $status))
            ->latest();

        if (! $user->isAdmin()) {
            $pelanggan = Pelanggan::firstOrCreate(['user_id' => $user->id]);
            $query->where('pelanggan_id', $pelanggan->id);
        }

        return new ApiCollection($query->paginate($perPage), PesananResource::class, 'Daftar pesanan berhasil diambil.');
    }

    public function show(Pesanan $pesanan): JsonResponse
    {
        Gate::authorize('view', $pesanan);
        $pesanan->load(['pelanggan.user', 'detail.produk']);

        return response()->json([
            'success' => true,
            'message' => 'Detail pesanan berhasil diambil.',
            'data' => new PesananResource($pesanan),
        ], 200);
    }

    /** Endpoint aturan bisnis: checkout dalam DB::transaction, stok berkurang, total dihitung di server. */
    public function checkout(CheckoutRequest $request, CheckoutService $checkoutService): JsonResponse
    {
        $pelanggan = Pelanggan::firstOrCreate(['user_id' => $request->user()->id]);
        $data = $request->validated();

        try {
            $pesanan = $checkoutService->checkout(
                $pelanggan,
                $data['items'],
                $data['alamat_pengiriman'],
                $data['catatan'] ?? null
            );
        } catch (StokTidakCukupException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Checkout berhasil diproses.',
            'data' => new PesananResource($pesanan->load(['pelanggan.user', 'detail.produk'])),
        ], 201);
    }
}
