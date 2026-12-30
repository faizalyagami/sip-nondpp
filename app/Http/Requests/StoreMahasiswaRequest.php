<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('mahasiswa')?->id;
        return [
            'npm'              => ['required', 'string', 'max:20', Rule::unique('mahasiswas', 'npm')->ignore($id)],
            'nama_lengkap'     => ['required', 'string', 'max:255'],
            'program_studi_id' => ['required', 'exists:program_studis,id'],
            'angkatan'         => ['required', 'integer', 'min:1990', 'max:2100'],
            'email'            => ['nullable', 'email', 'max:255', Rule::unique('mahasiswas', 'email')->ignore($id)],
            'no_hp'            => ['nullable', 'string', 'max:20'],
            'status'           => ['required', 'in:aktif,cuti,lulus,nonaktif'],
            'password'         => [$id ? 'nullable' : 'nullable', 'string', 'min:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'npm.unique'       => 'NPM sudah terdaftar.',
            'email.unique'     => 'Email sudah digunakan mahasiswa lain.',
        ];
    }
}
