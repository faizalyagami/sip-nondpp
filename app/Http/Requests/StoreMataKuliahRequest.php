<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMataKuliahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('mata_kuliah')?->id;
        return [
            'kode'             => ['required', 'string', 'max:20', Rule::unique('mata_kuliahs', 'kode')->ignore($id)],
            'nama'             => ['required', 'string', 'max:255'],
            'program_studi_id' => ['required', 'exists:program_studis,id'],
            'sks'              => ['required', 'integer', 'min:1', 'max:10'],
            'jenis_pembayaran' => ['required', 'in:non_dpp,praktikum,seminar,lainnya'],
            'tarif_default'    => ['required', 'numeric', 'min:0'],
            'deskripsi'        => ['nullable', 'string'],
            'is_active'        => ['boolean'],
        ];
    }
}
