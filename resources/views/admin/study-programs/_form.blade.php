@php
    $isEdit = isset($studyProgram);
    $currentImage = ($isEdit && $studyProgram->gambar) ? (str_starts_with($studyProgram->gambar, 'images/') ? asset($studyProgram->gambar) : asset('storage/' . ltrim($studyProgram->gambar, '/'))) : null;
@endphp
<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    <div class="space-y-4 rounded-lg border border-border bg-surface-card p-6 shadow-card lg:col-span-7">
        <div class="space-y-1.5"><label for="nama" class="block font-label text-label-md">Nama Program Studi <span class="text-danger">*</span></label><input id="nama" type="text" name="nama" value="{{ old('nama', $studyProgram->nama ?? '') }}" required class="uia-input">@error('nama') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror</div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="space-y-1.5"><label for="jenjang" class="block font-label text-label-md">Jenjang <span class="text-danger">*</span></label><input id="jenjang" type="text" name="jenjang" value="{{ old('jenjang', $studyProgram->jenjang ?? 'S1') }}" required class="uia-input" placeholder="D3/D4/S1/S2">@error('jenjang') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror</div>
            <div class="space-y-1.5"><label for="akreditasi" class="block font-label text-label-md">Akreditasi</label><input id="akreditasi" type="text" name="akreditasi" value="{{ old('akreditasi', $studyProgram->akreditasi ?? '') }}" class="uia-input" placeholder="Unggul / Baik Sekali / Baik"></div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="space-y-1.5"><label for="fakultas" class="block font-label text-label-md">Fakultas</label><input id="fakultas" type="text" name="fakultas" value="{{ old('fakultas', $studyProgram->fakultas ?? '') }}" class="uia-input"></div>
            <div class="space-y-1.5"><label for="nama_ketua_prodi" class="block font-label text-label-md">Ketua Program Studi</label><input id="nama_ketua_prodi" type="text" name="nama_ketua_prodi" value="{{ old('nama_ketua_prodi', $studyProgram->nama_ketua_prodi ?? '') }}" class="uia-input"></div>
        </div>
        <div class="space-y-1.5"><label for="deskripsi" class="block font-label text-label-md">Deskripsi <span class="text-danger">*</span></label><textarea id="deskripsi" name="deskripsi" rows="5" required class="uia-input">{{ old('deskripsi', $studyProgram->deskripsi ?? '') }}</textarea>@error('deskripsi') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror</div>
    </div>
    <div class="space-y-5 lg:col-span-5">
        <div class="rounded-lg border border-border bg-surface-card p-6 shadow-card"><x-image-preview name="gambar" label="Foto Program Studi" :current="$currentImage" /></div>
        <div class="space-y-4 rounded-lg border border-border bg-surface-card p-6 shadow-card">
            <div class="space-y-1.5"><label for="urutan" class="block font-label text-label-md">Urutan</label><input id="urutan" type="number" min="1" name="urutan" value="{{ old('urutan', $studyProgram->urutan ?? 1) }}" class="uia-input tabular-nums"></div>
            <x-toggle name="is_active" :checked="old('is_active', $studyProgram->is_active ?? true)" label="Tampilkan di Portal" />
        </div>
    </div>
</div>
<div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.study-programs.index') }}" class="uia-btn-outline">Batal</a>
    <button type="submit" class="uia-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</button>
</div>
