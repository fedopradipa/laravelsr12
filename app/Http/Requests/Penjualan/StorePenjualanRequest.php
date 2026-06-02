<?php

namespace App\Http\Requests\Penjualan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePenjualanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_produk' => ['required', 'exists:produk,id_produk'],
            'tanggal' => [
                'required',
                'date',
                Rule::unique('penjualan', 'tanggal')
                    ->where(fn ($query) => $query->where('id_produk', $this->input('id_produk'))),
            ],
            'jumlah_terjual' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_produk.required' => 'Produk wajib dipilih.',
            'id_produk.exists' => 'Produk tidak valid.',

            'tanggal.required' => 'Tanggal penjualan wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.unique' => 'Produk ini sudah memiliki data penjualan pada tanggal tersebut.',

            'jumlah_terjual.required' => 'Jumlah terjual wajib diisi.',
            'jumlah_terjual.integer' => 'Jumlah terjual harus berupa angka bulat.',
            'jumlah_terjual.min' => 'Jumlah terjual minimal 1.',
        ];
    }
}