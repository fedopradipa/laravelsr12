<?php

namespace App\Http\Requests\Produk;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $idProduk = $this->route('produk')?->id_produk ?? $this->route('produk');

        return [
            'id_kategori_produk' => [
                'required',
                'exists:kategori_produk,id_kategori_produk',
            ],
            'kode_produk' => [
                'required',
                'string',
                'max:50',
                Rule::unique('produk', 'kode_produk')->ignore($idProduk, 'id_produk'),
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
        ];
    }
}