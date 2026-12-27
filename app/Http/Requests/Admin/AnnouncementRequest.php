<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'hapus_lampiran' => ['nullable', 'boolean'],
            'tanggal_terbit' => ['required', 'date'],
            'tanggal_berakhir' => ['nullable', 'date', 'after_or_equal:tanggal_terbit'],
            'status' => ['nullable', Rule::in(['draft', 'published'])],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'isi.required' => 'Isi pengumuman wajib diisi.',
            'lampiran.file' => 'Lampiran pengumuman harus berupa berkas valid.',
            'lampiran.mimes' => 'Format lampiran yang didukung: PDF, DOC, atau DOCX.',
            'lampiran.max' => 'Ukuran lampiran maksimal 5 MB.',
            'tanggal_terbit.required' => 'Tanggal terbit wajib diisi.',
            'tanggal_berakhir.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal terbit.',
        ];
    }
}
