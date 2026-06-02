<?php

namespace App\Http\Requests\Produk;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kategori_produk' => [
                'required',
                'exists:kategori_produk,id_kategori_produk',
            ],
            'kode_produk' => [
                'required',
                'string',
                'max:50',
                'unique:produk,kode_produk',
            ],
            'nama_produk' => [
                'required',
                'string',
                'max:255',
            ],
            'satuan' => [
                'required',
                'string',
                'max:50',
            ],
            'harga_beli' => [
                'required',
                'numeric',
                'min:0',
            ],
            'harga' => [
                'required',
                'numeric',
                'min:0',
            ],
            'stok_awal' => [
                'required',
                'integer',
                'min:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'id_kategori_produk.required' => 'Kategori produk wajib dipilih.',
            'id_kategori_produk.exists' => 'Kategori produk tidak ditemukan.',
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'kode_produk.unique' => 'Kode produk sudah digunakan.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'satuan.required' => 'Satuan produk wajib diisi.',
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'harga.numeric' => 'Harga jual harus berupa angka.',
            'stok_awal.required' => 'Stok awal wajib diisi.',
            'stok_awal.integer' => 'Stok awal harus berupa angka bulat.',
        ];
    }
}