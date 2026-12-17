<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProdukResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'slug' => $this->slug,
            'deskripsi' => $this->deskripsi,
            'harga' => $this->harga,
            'stok' => $this->stok,
            'aktif' => $this->aktif,
            'foto_url' => $this->foto_url,
            'kategori' => new KategoriResource($this->whenLoaded('kategori')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
