@php $isEdit = isset($systemLink); @endphp
<div class="max-w-2xl space-y-5 rounded-lg border border-border bg-surface-card p-6 shadow-card">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="space-y-1.5 sm:col-span-2"><label for="nama" class="block font-label text-label-md">Nama Tautan <span class="text-danger">*</span></label><input id="nama" type="text" name="nama" value="{{ old('nama', $systemLink->nama ?? '') }}" required class="uia-input">@error('nama') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror</div>
        <div class="space-y-1.5"><label for="urutan" class="block font-label text-label-md">Urutan</label><input id="urutan" type="number" min="1" name="urutan" value="{{ old('urutan', $systemLink->urutan ?? 1) }}" class="uia-input tabular-nums"></div>
    </div>
    <div class="space-y-1.5"><label for="url" class="block font-label text-label-md">URL Tujuan <span class="text-danger">*</span></label><input id="url" type="text" name="url" value="{{ old('url', $systemLink->url ?? '') }}" required class="uia-input" placeholder="/agenda?mode=kalender atau https://...">@error('url') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror</div>
    <x-toggle name="is_active" :checked="old('is_active', $systemLink->is_active ?? true)" label="Tampilkan di Footer" />
    <div class="flex flex-col-reverse gap-2.5 border-t border-border pt-4 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.system-links.index') }}" class="uia-btn-outline">Batal</a>
        <button type="submit" class="uia-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Tautan' }}</button>
    </div>
</div>
