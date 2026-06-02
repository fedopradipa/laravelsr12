<?php

namespace App\Http\Requests\PengadaanProduk;

use Illuminate\Foundation\Http\FormRequest;

class StorePengadaanProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal_pengadaan' => [
                'required',
                'date',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.id_produk' => [
                'required',
                'integer',
                'exists:produk,id_produk',
            ],

            'items.*.jumlah' => [
                'required',
                'integer',
                'min:1',
            ],

            'items.*.harga_beli' => [
                'required',
                'numeric',
                'min:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_pengadaan.required' => 'Tanggal pengadaan wajib diisi.',
            'tanggal_pengadaan.date' => 'Tanggal pengadaan tidak valid.',

            'items.required' => 'Minimal satu produk harus ditambahkan.',
            'items.array' => 'Format produk tidak valid.',
            'items.min' => 'Minimal satu produk harus ditambahkan.',

            'items.*.id_produk.required' => 'Produk wajib dipilih.',
            'items.*.id_produk.exists' => 'Produk yang dipilih tidak ditemukan.',

            'items.*.jumlah.required' => 'Jumlah produk wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah produk harus berupa angka.',
            'items.*.jumlah.min' => 'Jumlah produk minimal 1.',

            'items.*.harga_beli.required' => 'Harga beli wajib diisi.',
            'items.*.harga_beli.numeric' => 'Harga beli harus berupa angka.',
            'items.*.harga_beli.min' => 'Harga beli tidak boleh bernilai negatif.',
        ];
    }

    public function attributes(): array
    {
        return [
            'tanggal_pengadaan' => 'tanggal pengadaan',
            'items' => 'produk',
            'items.*.id_produk' => 'produk',
            'items.*.jumlah' => 'jumlah',
            'items.*.harga_beli' => 'harga beli',
        ];
    }
}