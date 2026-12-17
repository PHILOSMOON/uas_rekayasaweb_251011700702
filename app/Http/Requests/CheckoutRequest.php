<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'pelanggan';
    }

    public function rules(): array
    {
        return [
            'alamat_pengiriman' => ['required', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.produk_id' => ['required', 'integer', 'exists:produk,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'alamat_pengiriman.required' => 'Alamat pengiriman wajib diisi.',
            'alamat_pengiriman.max' => 'Alamat pengiriman maksimal 500 karakter.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
            'items.required' => 'Minimal pilih satu produk untuk dipesan.',
            'items.array' => 'Format daftar produk tidak valid.',
            'items.min' => 'Minimal pilih satu produk untuk dipesan.',
            'items.*.produk_id.required' => 'Produk wajib dipilih.',
            'items.*.produk_id.exists' => 'Produk tidak ditemukan.',
            'items.*.jumlah.required' => 'Jumlah beli wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah beli harus berupa angka.',
            'items.*.jumlah.min' => 'Jumlah beli minimal 1.',
        ];
    }
}
