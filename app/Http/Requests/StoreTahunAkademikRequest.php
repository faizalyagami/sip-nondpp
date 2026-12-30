<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTahunAkademikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Route parameter bisa berupa model binding {tahunAkademik} atau {tahun_akademik}
        $tahunAkademik = $this->route('tahunAkademik') ?? $this->route('tahun_akademik');
        $id = $tahunAkademik?->id;

        return [
            'tahun' => [
                'required',
                'string',
                'max:9',
                'regex:/^\d{4}\/\d{4}$/',
            ],
            'semester' => [
                'required',
                'in:ganjil,genap,pendek',
                Rule::unique('tahun_akademiks', 'semester')
                    ->where(fn($q) => $q->where('tahun', $this->input('tahun')))
                    ->ignore($id),
            ],
            'tanggal_mulai'    => ['required', 'date'],
            'tanggal_berakhir' => ['required', 'date', 'after:tanggal_mulai'],
            'is_active'        => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'tahun.required'       => 'Tahun akademik wajib diisi.',
            'tahun.regex'          => 'Format tahun akademik harus YYYY/YYYY, contoh 2024/2025.',
            'semester.unique'      => 'Tahun akademik dan semester tersebut sudah ada.',
            'tanggal_berakhir.after' => 'Tanggal berakhir harus setelah tanggal mulai.',
        ];
    }
}
