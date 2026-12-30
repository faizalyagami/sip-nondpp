<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTagihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mahasiswa_ids'      => ['required', 'array', 'min:1'],
            'mahasiswa_ids.*'    => ['exists:mahasiswas,id'],
            'mata_kuliah_ids'    => ['required', 'array', 'min:1'],
            'mata_kuliah_ids.*'  => ['exists:mata_kuliahs,id'],
            'tahun_akademik_id'  => ['required', 'exists:tahun_akademiks,id'],
            'tanggal_tagihan'    => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_tagihan'],
            'diskon'             => ['nullable', 'numeric', 'min:0'],
            'biaya_tambahan'     => ['nullable', 'numeric', 'min:0'],
            'catatan'            => ['nullable', 'string', 'max:500'],
        ];
    }
}
