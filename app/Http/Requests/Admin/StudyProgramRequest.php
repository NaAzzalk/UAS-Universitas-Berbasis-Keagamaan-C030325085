<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'jenjang' => ['required', 'string', 'max:30'],
            'fakultas' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'akreditasi' => ['nullable', 'string', 'max:50'],
            'nama_ketua_prodi' => ['nullable', 'string', 'max:150'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama program studi wajib diisi.',
            'jenjang.required' => 'Jenjang pendidikan wajib diisi.',
            'deskripsi.required' => 'Deskripsi program studi wajib diisi.',
            'gambar.image' => 'Berkas harus berupa gambar.',
            'gambar.mimes' => 'Format gambar yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
