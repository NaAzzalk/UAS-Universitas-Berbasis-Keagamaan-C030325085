@extends('layouts.admin')

@section('title', 'Sambutan Pimpinan')
@section('breadcrumb', 'Sambutan Pimpinan')

@php
    $currentPhoto = $leaderMessage->foto
        ? (str_starts_with($leaderMessage->foto, 'images/') ? asset($leaderMessage->foto) : asset('storage/' . ltrim($leaderMessage->foto, '/')))
        : null;
@endphp

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="font-title text-2xl font-bold text-on-surface">Sambutan Pimpinan</h1>
            <p class="mt-1 text-body-sm text-on-surface-secondary">Perbarui profil, kutipan, dan sambutan lengkap rektor yang tampil pada beranda.</p>
        </div>

        <form method="POST" action="{{ route('admin.leader-messages.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="space-y-4 rounded-lg border border-border bg-surface-card p-6 shadow-card lg:col-span-8">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label for="nama_pimpinan" class="block font-label text-label-md">Nama Pimpinan <span class="text-danger">*</span></label>
                            <input id="nama_pimpinan" type="text" name="nama_pimpinan" value="{{ old('nama_pimpinan', $leaderMessage->nama_pimpinan) }}" required class="uia-input">
                            @error('nama_pimpinan') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-1.5">
                            <label for="jabatan" class="block font-label text-label-md">Jabatan <span class="text-danger">*</span></label>
                            <input id="jabatan" type="text" name="jabatan" value="{{ old('jabatan', $leaderMessage->jabatan) }}" required class="uia-input">
                            @error('jabatan') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="judul" class="block font-label text-label-md">Judul Sambutan</label>
                        <input id="judul" type="text" name="judul" value="{{ old('judul', $leaderMessage->judul) }}" class="uia-input">
                    </div>

                    <div class="space-y-1.5">
                        <label for="kutipan" class="block font-label text-label-md">Kutipan Utama</label>
                        <textarea id="kutipan" name="kutipan" rows="3" class="uia-input">{{ old('kutipan', $leaderMessage->kutipan) }}</textarea>
                    </div>

                    <div class="space-y-1.5">
                        <label for="isi_sambutan" class="block font-label text-label-md">Isi Sambutan Lengkap <span class="text-danger">*</span></label>
                        <textarea id="isi_sambutan" name="isi_sambutan" rows="8" required class="uia-input">{{ old('isi_sambutan', $leaderMessage->isi_sambutan) }}</textarea>
                        @error('isi_sambutan') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="space-y-5 lg:col-span-4">
                    <div class="rounded-lg border border-border bg-surface-card p-6 shadow-card">
                        <x-image-preview name="foto" label="Foto Pimpinan" :current="$currentPhoto" aspect="aspect-square" />
                    </div>
                    <div class="rounded-lg border border-border bg-surface-card p-6 shadow-card">
                        <x-toggle name="is_active" :checked="old('is_active', $leaderMessage->exists ? $leaderMessage->is_active : true)" label="Tampilkan di Beranda" />
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="uia-btn-primary">Simpan Sambutan</button>
            </div>
        </form>
    </div>
@endsection
