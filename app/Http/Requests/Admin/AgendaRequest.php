<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AgendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'jenis' => ['required', Rule::in(['Agenda Kajian', 'Jadwal Kegiatan'])],
            'kategori' => ['required', 'string', 'max:100'],
            'pemateri' => ['required', 'string', 'max:150'],
            'lokasi' => ['required', 'string', 'max:150'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kuota' => ['required', 'integer', 'min:0', 'max:100000'],
            'link' => ['nullable', 'url', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status_acara' => ['required', Rule::in(['Akan Datang', 'Berlangsung', 'Selesai'])],
            'publikasi' => ['nullable', Rule::in(['Draft', 'Published'])],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'deskripsi' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul agenda wajib diisi.',
            'judul.max' => 'Judul agenda maksimal 200 karakter.',
            'jenis.required' => 'Jenis agenda wajib dipilih.',
            'jenis.in' => 'Jenis agenda tidak valid.',
            'kategori.required' => 'Kategori agenda wajib diisi.',
            'pemateri.required' => 'Nama pemateri atau penanggung jawab wajib diisi.',
            'lokasi.required' => 'Lokasi pelaksanaan wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'jam_mulai.required' => 'Jam mulai wajib diisi (format JJ:MM).',
            'jam_mulai.date_format' => 'Format jam mulai harus JJ:MM (contoh 09:00).',
            'jam_selesai.required' => 'Jam selesai wajib diisi (format JJ:MM).',
            'jam_selesai.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
            'kuota.integer' => 'Kuota peserta harus berupa angka bulat.',
            'link.url' => 'Tautan pendaftaran atau streaming harus berupa URL yang valid.',
            'gambar.image' => 'Poster agenda harus berupa berkas gambar.',
            'gambar.mimes' => 'Format gambar yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'status_acara.required' => 'Status acara wajib dipilih.',
            'deskripsi.required' => 'Deskripsi agenda wajib diisi.',
        ];
    }
}
