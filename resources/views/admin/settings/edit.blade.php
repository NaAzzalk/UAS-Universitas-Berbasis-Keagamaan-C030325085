@extends('layouts.admin')

@section('title', 'Pengaturan Situs')
@section('breadcrumb', 'Pengaturan Situs')

@php
    $currentLogo = $setting->logo
        ? (str_starts_with($setting->logo, 'images/') ? asset($setting->logo) : asset('storage/' . ltrim($setting->logo, '/')))
        : null;
@endphp

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="font-title text-2xl font-bold text-on-surface">Pengaturan Identitas Situs</h1>
            <p class="mt-1 text-body-sm text-on-surface-secondary">Atur identitas kampus, kontak resmi, media sosial, logo, dan teks footer portal.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="space-y-5 rounded-lg border border-border bg-surface-card p-6 shadow-card lg:col-span-7">
                    <h2 class="border-b border-border pb-3 font-title text-title-md">Identitas &amp; Kontak</h2>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label for="nama_institusi" class="block font-label text-label-md">Nama Institusi <span class="text-danger">*</span></label>
                            <input id="nama_institusi" type="text" name="nama_institusi" value="{{ old('nama_institusi', $setting->nama_institusi) }}" required class="uia-input">
                            @error('nama_institusi') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-1.5">
                            <label for="singkatan" class="block font-label text-label-md">Singkatan</label>
                            <input id="singkatan" type="text" name="singkatan" value="{{ old('singkatan', $setting->singkatan) }}" class="uia-input">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="tagline" class="block font-label text-label-md">Tagline</label>
                        <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $setting->tagline) }}" class="uia-input">
                    </div>

                    <div class="space-y-1.5">
                        <label for="alamat" class="block font-label text-label-md">Alamat Kampus</label>
                        <textarea id="alamat" name="alamat" rows="3" class="uia-input">{{ old('alamat', $setting->alamat) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="space-y-1.5"><label for="telepon" class="block font-label text-label-md">Telepon</label><input id="telepon" type="text" name="telepon" value="{{ old('telepon', $setting->telepon) }}" class="uia-input tabular-nums"></div>
                        <div class="space-y-1.5"><label for="email" class="block font-label text-label-md">Email Resmi</label><input id="email" type="email" name="email" value="{{ old('email', $setting->email) }}" class="uia-input">@error('email') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror</div>
                        <div class="space-y-1.5"><label for="jam_layanan" class="block font-label text-label-md">Jam Layanan</label><input id="jam_layanan" type="text" name="jam_layanan" value="{{ old('jam_layanan', $setting->jam_layanan) }}" class="uia-input"></div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="teks_footer" class="block font-label text-label-md">Teks Hak Cipta Footer</label>
                        <input id="teks_footer" type="text" name="teks_footer" value="{{ old('teks_footer', $setting->teks_footer) }}" class="uia-input">
                    </div>
                </div>

                <div class="space-y-5 lg:col-span-5">
                    <div class="rounded-lg border border-border bg-surface-card p-6 shadow-card">
                        <x-image-preview name="logo" label="Logo Institusi (Opsional)" :current="$currentLogo" aspect="aspect-square" />
                    </div>

                    <div class="space-y-4 rounded-lg border border-border bg-surface-card p-6 shadow-card">
                        <h2 class="border-b border-border pb-3 font-title text-title-md">Media Sosial</h2>
                        <div class="space-y-1.5"><label for="facebook" class="block font-label text-label-md">Facebook</label><input id="facebook" type="url" name="facebook" value="{{ old('facebook', $setting->facebook) }}" class="uia-input" placeholder="https://facebook.com/...">@error('facebook') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror</div>
                        <div class="space-y-1.5"><label for="instagram" class="block font-label text-label-md">Instagram</label><input id="instagram" type="url" name="instagram" value="{{ old('instagram', $setting->instagram) }}" class="uia-input" placeholder="https://instagram.com/...">@error('instagram') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror</div>
                        <div class="space-y-1.5"><label for="youtube" class="block font-label text-label-md">YouTube</label><input id="youtube" type="url" name="youtube" value="{{ old('youtube', $setting->youtube) }}" class="uia-input" placeholder="https://youtube.com/...">@error('youtube') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror</div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="uia-btn-primary">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
@endsection
