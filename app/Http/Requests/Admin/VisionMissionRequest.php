<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VisionMissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenis' => ['required', Rule::in(['visi', 'misi', 'tujuan'])],
            'isi' => ['required', 'string'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis.required' => 'Jenis (visi, misi, atau tujuan) wajib dipilih.',
            'jenis.in' => 'Jenis tidak valid.',
            'isi.required' => 'Isi pernyataan wajib diisi.',
        ];
    }
}
