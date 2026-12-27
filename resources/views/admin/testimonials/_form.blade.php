@php
    $isEdit = isset($testimonial);
    $currentImage = ($isEdit && $testimonial->foto) ? (str_starts_with($testimonial->foto, 'images/') ? asset($testimonial->foto) : asset('storage/' . ltrim($testimonial->foto, '/'))) : null;
@endphp
<div class="max-w-3xl space-y-5 rounded-lg border border-border bg-surface-card p-6 shadow-card">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="space-y-1.5"><label for="nama" class="block font-label text-label-md">Nama <span class="text-danger">*</span></label><input id="nama" type="text" name="nama" value="{{ old('nama', $testimonial->nama ?? '') }}" required class="uia-input">@error('nama') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror</div>
        <div class="space-y-1.5"><label for="asal_status" class="block font-label text-label-md">Asal / Status <span class="text-danger">*</span></label><input id="asal_status" type="text" name="asal_status" value="{{ old('asal_status', $testimonial->asal_status ?? '') }}" required class="uia-input" placeholder="Alumni 2023 • PAI">@error('asal_status') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror</div>
        <div class="space-y-1.5"><label for="urutan" class="block font-label text-label-md">Urutan</label><input id="urutan" type="number" min="1" name="urutan" value="{{ old('urutan', $testimonial->urutan ?? 1) }}" class="uia-input tabular-nums"></div>
    </div>
    <div class="space-y-1.5"><label for="isi_testimoni" class="block font-label text-label-md">Isi Testimoni <span class="text-danger">*</span></label><textarea id="isi_testimoni" name="isi_testimoni" rows="4" required class="uia-input">{{ old('isi_testimoni', $testimonial->isi_testimoni ?? '') }}</textarea>@error('isi_testimoni') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror</div>
    <x-image-preview name="foto" label="Foto Profil (Opsional)" :current="$currentImage" aspect="aspect-square" />
    <x-toggle name="is_active" :checked="old('is_active', $testimonial->is_active ?? true)" label="Tampilkan di Beranda" />
    <div class="flex flex-col-reverse gap-2.5 border-t border-border pt-4 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.testimonials.index') }}" class="uia-btn-outline">Batal</a>
        <button type="submit" class="uia-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Testimoni' }}</button>
    </div>
</div>
