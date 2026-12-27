<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_institusi' => ['required', 'string', 'max:150'],
            'singkatan' => ['nullable', 'string', 'max:50'],
            'tagline' => ['nullable', 'string', 'max:180'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:120'],
            'jam_layanan' => ['nullable', 'string', 'max:120'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'youtube' => ['nullable', 'url', 'max:255'],
            'teks_footer' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_institusi.required' => 'Nama institusi wajib diisi.',
            'logo.image' => 'Logo institusi harus berupa berkas gambar.',
            'logo.mimes' => 'Format logo yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
            'email.email' => 'Format email resmi tidak valid.',
            'facebook.url' => 'Tautan Facebook harus berupa URL yang valid.',
            'instagram.url' => 'Tautan Instagram harus berupa URL yang valid.',
            'youtube.url' => 'Tautan YouTube harus berupa URL yang valid.',
        ];
    }
}
