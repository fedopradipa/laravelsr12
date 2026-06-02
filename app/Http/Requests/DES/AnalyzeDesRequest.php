<?php

namespace App\Http\Requests\DES;

use Illuminate\Foundation\Http\FormRequest;

class AnalyzeDesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_hasil_kmeans' => ['required', 'exists:hasil_kmeans,id_hasil_kmeans'],
            'cluster_dipilih' => ['required', 'integer', 'min:1'],
            'id_produk' => ['required', 'exists:produk,id_produk'],

            'periode_awal_des' => ['required', 'date'],
            'periode_akhir_des' => ['required', 'date', 'after_or_equal:periode_awal_des'],

            'jumlah_periode_prediksi' => ['required', 'integer', 'min:1', 'max:3'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_hasil_kmeans.required' => 'Hasil K-Means wajib dipilih.',
            'id_hasil_kmeans.exists' => 'Hasil K-Means tidak valid.',

            'cluster_dipilih.required' => 'Cluster wajib dipilih.',
            'id_produk.required' => 'Produk wajib dipilih.',
            'id_produk.exists' => 'Produk tidak valid.',

            'periode_awal_des.required' => 'Periode awal DES wajib diisi.',
            'periode_akhir_des.required' => 'Periode akhir DES wajib diisi.',
            'periode_akhir_des.after_or_equal' => 'Periode akhir DES harus setelah atau sama dengan periode awal.',

            'jumlah_periode_prediksi.required' => 'Jumlah periode prediksi wajib diisi.',
            'jumlah_periode_prediksi.max' => 'Jumlah periode prediksi maksimal 3 bulan.',
        ];
    }
}