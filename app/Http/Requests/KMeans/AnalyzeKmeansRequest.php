<?php

namespace App\Http\Requests\KMeans;

use Illuminate\Foundation\Http\FormRequest;

class AnalyzeKmeansRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'periode_awal' => ['required', 'date'],
            'periode_akhir' => ['required', 'date', 'after_or_equal:periode_awal'],
        ];
    }

    public function messages(): array
    {
        return [
            'periode_awal.required' => 'Periode awal wajib diisi.',
            'periode_awal.date' => 'Format periode awal tidak valid.',

            'periode_akhir.required' => 'Periode akhir wajib diisi.',
            'periode_akhir.date' => 'Format periode akhir tidak valid.',
            'periode_akhir.after_or_equal' => 'Periode akhir harus sama atau setelah periode awal.',
        ];
    }
}