<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePerwalianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mahasiswa_ids'     => ['required', 'array', 'min:1'],
            'mahasiswa_ids.*'   => ['exists:mahasiswas,id'],
            'mata_kuliah_ids'   => ['required', 'array', 'min:1'],
            'mata_kuliah_ids.*' => ['exists:mata_kuliahs,id'],
            'tahun_akademik_id' => ['required', 'exists:tahun_akademiks,id'],
        ];
    }
}
