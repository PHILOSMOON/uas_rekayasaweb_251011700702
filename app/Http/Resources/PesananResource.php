<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PesananResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode' => $this->kode,
            'pelanggan_id' => $this->pelanggan_id,
            'pelanggan_nama' => $this->whenLoaded('pelanggan', fn () => $this->pelanggan?->user?->name),
            'total' => $this->total,
            'status' => $this->status,
            'alamat_pengiriman' => $this->alamat_pengiriman,
            'catatan' => $this->catatan,
            'items' => DetailPesananResource::collection($this->whenLoaded('detail')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
