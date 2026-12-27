<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['required', 'string', 'max:100'],
            'ringkasan' => ['required', 'string', 'max:500'],
            'isi' => ['required', 'string'],
            'gambar_sampul' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['nullable', Rule::in(['draft', 'published'])],
            'tanggal_terbit' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul berita wajib diisi.',
            'kategori.required' => 'Kategori berita wajib diisi.',
            'ringkasan.required' => 'Ringkasan berita wajib diisi.',
            'isi.required' => 'Isi berita wajib diisi.',
            'gambar_sampul.image' => 'Gambar sampul harus berupa berkas gambar.',
            'gambar_sampul.mimes' => 'Format gambar yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'gambar_sampul.max' => 'Ukuran gambar sampul maksimal 2 MB.',
            'tanggal_terbit.date' => 'Format tanggal terbit tidak valid.',
        ];
    }
}
