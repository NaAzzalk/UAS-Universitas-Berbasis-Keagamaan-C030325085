@php $isEdit = isset($visionMission); @endphp
<div class="max-w-2xl space-y-5 rounded-lg border border-border bg-surface-card p-6 shadow-card">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="space-y-1.5">
            <label for="jenis" class="block font-label text-label-md">Jenis <span class="text-danger">*</span></label>
            <select id="jenis" name="jenis" required class="uia-select">
                @foreach (['visi' => 'Visi', 'misi' => 'Misi', 'tujuan' => 'Tujuan'] as $k => $lbl)
                    <option value="{{ $k }}" @selected(old('jenis', $visionMission->jenis ?? 'misi') === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            @error('jenis') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>
        <div class="space-y-1.5">
            <label for="urutan" class="block font-label text-label-md">Urutan</label>
            <input id="urutan" type="number" min="1" name="urutan" value="{{ old('urutan', $visionMission->urutan ?? 1) }}" class="uia-input tabular-nums">
        </div>
    </div>
    <div class="space-y-1.5">
        <label for="isi" class="block font-label text-label-md">Isi Pernyataan <span class="text-danger">*</span></label>
        <textarea id="isi" name="isi" rows="4" required class="uia-input">{{ old('isi', $visionMission->isi ?? '') }}</textarea>
        @error('isi') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
    </div>
    <x-toggle name="is_active" :checked="old('is_active', $visionMission->is_active ?? true)" label="Tampilkan di Beranda" />
    <div class="flex flex-col-reverse gap-2.5 border-t border-border pt-4 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.vision-missions.index') }}" class="uia-btn-outline">Batal</a>
        <button type="submit" class="uia-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data' }}</button>
    </div>
</div>
