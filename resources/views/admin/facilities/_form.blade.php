@php
    $isEdit = isset($facility);
    $currentImage = ($isEdit && $facility->gambar) ? (str_starts_with($facility->gambar, 'images/') ? asset($facility->gambar) : asset('storage/' . ltrim($facility->gambar, '/'))) : null;
@endphp
<div class="max-w-3xl space-y-5 rounded-lg border border-border bg-surface-card p-6 shadow-card">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="space-y-1.5 sm:col-span-2"><label for="nama" class="block font-label text-label-md">Nama Fasilitas <span class="text-danger">*</span></label><input id="nama" type="text" name="nama" value="{{ old('nama', $facility->nama ?? '') }}" required class="uia-input">@error('nama') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror</div>
        <div class="space-y-1.5"><label for="urutan" class="block font-label text-label-md">Urutan</label><input id="urutan" type="number" min="1" name="urutan" value="{{ old('urutan', $facility->urutan ?? 1) }}" class="uia-input tabular-nums"></div>
    </div>
    <div class="space-y-1.5"><label for="deskripsi" class="block font-label text-label-md">Deskripsi</label><textarea id="deskripsi" name="deskripsi" rows="4" class="uia-input">{{ old('deskripsi', $facility->deskripsi ?? '') }}</textarea></div>
    <x-image-preview name="gambar" label="Foto Fasilitas" :current="$currentImage" />
    <x-toggle name="is_active" :checked="old('is_active', $facility->is_active ?? true)" label="Tampilkan di Portal" />
    <div class="flex flex-col-reverse gap-2.5 border-t border-border pt-4 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.facilities.index') }}" class="uia-btn-outline">Batal</a>
        <button type="submit" class="uia-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</button>
    </div>
</div>
