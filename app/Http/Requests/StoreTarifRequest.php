<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTarifRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mata_kuliah_id'    => ['required', 'exists:mata_kuliahs,id'],
            'tahun_akademik_id' => ['required', 'exists:tahun_akademiks,id'],
            'tarif_normal'      => ['required', 'numeric', 'min:0'],
            'diskon'            => ['nullable', 'numeric', 'min:0', 'lte:tarif_normal'],
            'tanggal_berlaku'   => ['required', 'date'],
            'is_active'         => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return ['diskon.lte' => 'Diskon tidak boleh melebihi tarif normal.'];
    }
}
