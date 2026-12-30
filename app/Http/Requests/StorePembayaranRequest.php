<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tagihan_id'        => ['required', 'exists:tagihans,id'],
            'tanggal_pembayaran' => ['required', 'date'],
            'metode'            => ['required', 'in:transfer_bank,tunai'],
            'nominal'           => ['required', 'numeric', 'min:1'],
            'no_referensi'      => ['nullable', 'string', 'max:100'],
            'catatan'           => ['nullable', 'string', 'max:500'],
            'bukti'             => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }
}
