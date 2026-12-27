@php
    $isEdit = isset($heroSlide);
    $currentImage = ($isEdit && $heroSlide->gambar) ? (str_starts_with($heroSlide->gambar, 'images/') ? asset($heroSlide->gambar) : asset('storage/' . ltrim($heroSlide->gambar, '/'))) : null;
@endphp
<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    <div class="space-y-4 rounded-lg border border-border bg-surface-card p-6 shadow-card lg:col-span-7">
        <div class="space-y-1.5">
            <label for="eyebrow" class="block font-label text-label-md">Label Atas (Eyebrow)</label>
            <input id="eyebrow" type="text" name="eyebrow" value="{{ old('eyebrow', $heroSlide->eyebrow ?? '') }}" class="uia-input">
            @error('eyebrow') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>
        <div class="space-y-1.5">
            <label for="judul" class="block font-label text-label-md">Judul Slide <span class="text-danger">*</span></label>
            <input id="judul" type="text" name="judul" value="{{ old('judul', $heroSlide->judul ?? '') }}" required class="uia-input">
            @error('judul') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>
        <div class="space-y-1.5">
            <label for="subjudul" class="block font-label text-label-md">Subjudul</label>
            <textarea id="subjudul" name="subjudul" rows="3" class="uia-input">{{ old('subjudul', $heroSlide->subjudul ?? '') }}</textarea>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="space-y-1.5"><label for="teks_tombol" class="block font-label text-label-md">Teks Tombol Utama</label><input id="teks_tombol" type="text" name="teks_tombol" value="{{ old('teks_tombol', $heroSlide->teks_tombol ?? '') }}" class="uia-input"></div>
            <div class="space-y-1.5"><label for="tautan_tombol" class="block font-label text-label-md">Tautan Tombol Utama</label><input id="tautan_tombol" type="text" name="tautan_tombol" value="{{ old('tautan_tombol', $heroSlide->tautan_tombol ?? '') }}" class="uia-input"></div>
            <div class="space-y-1.5"><label for="teks_tombol_sekunder" class="block font-label text-label-md">Teks Tombol Sekunder</label><input id="teks_tombol_sekunder" type="text" name="teks_tombol_sekunder" value="{{ old('teks_tombol_sekunder', $heroSlide->teks_tombol_sekunder ?? '') }}" class="uia-input"></div>
            <div class="space-y-1.5"><label for="tautan_tombol_sekunder" class="block font-label text-label-md">Tautan Tombol Sekunder</label><input id="tautan_tombol_sekunder" type="text" name="tautan_tombol_sekunder" value="{{ old('tautan_tombol_sekunder', $heroSlide->tautan_tombol_sekunder ?? '') }}" class="uia-input"></div>
        </div>
    </div>
    <div class="space-y-5 lg:col-span-5">
        <div class="rounded-lg border border-border bg-surface-card p-6 shadow-card"><x-image-preview name="gambar" label="Gambar Latar Slide" :current="$currentImage" /></div>
        <div class="space-y-4 rounded-lg border border-border bg-surface-card p-6 shadow-card">
            <div class="space-y-1.5"><label for="urutan" class="block font-label text-label-md">Urutan</label><input id="urutan" type="number" min="1" name="urutan" value="{{ old('urutan', $heroSlide->urutan ?? 1) }}" class="uia-input tabular-nums"></div>
            <x-toggle name="is_active" :checked="old('is_active', $heroSlide->is_active ?? true)" label="Tampilkan Slide" />
        </div>
    </div>
</div>
<div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.hero-slides.index') }}" class="uia-btn-outline">Batal</a>
    <button type="submit" class="uia-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Slide' }}</button>
</div>
