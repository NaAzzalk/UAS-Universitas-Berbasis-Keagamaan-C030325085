<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'asal_status' => ['required', 'string', 'max:150'],
            'isi_testimoni' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama pemberi testimoni wajib diisi.',
            'asal_status.required' => 'Status atau asal pemberi testimoni wajib diisi.',
            'isi_testimoni.required' => 'Isi testimoni wajib diisi.',
            'foto.image' => 'Foto harus berupa berkas gambar.',
            'foto.mimes' => 'Format foto yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
