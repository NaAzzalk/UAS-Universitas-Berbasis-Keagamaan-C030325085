<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LeaderMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_pimpinan' => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:150'],
            'judul' => ['nullable', 'string', 'max:200'],
            'kutipan' => ['nullable', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'isi_sambutan' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_pimpinan.required' => 'Nama pimpinan wajib diisi.',
            'jabatan.required' => 'Jabatan pimpinan wajib diisi.',
            'isi_sambutan.required' => 'Isi sambutan pimpinan wajib diisi.',
            'foto.image' => 'Foto pimpinan harus berupa berkas gambar.',
            'foto.mimes' => 'Format foto yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto pimpinan maksimal 2 MB.',
        ];
    }
}
