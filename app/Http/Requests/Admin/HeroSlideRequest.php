<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class HeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'judul' => ['required', 'string', 'max:200'],
            'subjudul' => ['nullable', 'string', 'max:500'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'teks_tombol' => ['nullable', 'string', 'max:80'],
            'tautan_tombol' => ['nullable', 'string', 'max:255'],
            'teks_tombol_sekunder' => ['nullable', 'string', 'max:80'],
            'tautan_tombol_sekunder' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul slide wajib diisi.',
            'gambar.image' => 'Berkas slide harus berupa gambar.',
            'gambar.mimes' => 'Format gambar yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar slide maksimal 2 MB.',
        ];
    }
}
