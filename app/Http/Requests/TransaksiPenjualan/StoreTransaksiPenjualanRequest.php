<?php

namespace App\Http\Requests\TransaksiPenjualan;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransaksiPenjualanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal_transaksi' => [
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

            'items.*.harga_satuan' => [
                'required',
                'numeric',
                'min:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_transaksi.required' => 'Tanggal transaksi wajib diisi.',
            'tanggal_transaksi.date' => 'Tanggal transaksi tidak valid.',

            'items.required' => 'Minimal satu produk harus ditambahkan.',
            'items.array' => 'Format produk tidak valid.',
            'items.min' => 'Minimal satu produk harus ditambahkan.',

            'items.*.id_produk.required' => 'Produk wajib dipilih.',
            'items.*.id_produk.exists' => 'Produk yang dipilih tidak ditemukan.',

            'items.*.jumlah.required' => 'Jumlah produk wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah produk harus berupa angka.',
            'items.*.jumlah.min' => 'Jumlah produk minimal 1.',

            'items.*.harga_satuan.required' => 'Harga satuan wajib diisi.',
            'items.*.harga_satuan.numeric' => 'Harga satuan harus berupa angka.',
            'items.*.harga_satuan.min' => 'Harga satuan tidak boleh bernilai negatif.',
        ];
    }

    public function attributes(): array
    {
        return [
            'tanggal_transaksi' => 'tanggal transaksi',
            'items' => 'produk',
            'items.*.id_produk' => 'produk',
            'items.*.jumlah' => 'jumlah',
            'items.*.harga_satuan' => 'harga satuan',
        ];
    }
}