@php
    $isEdit = isset($announcement);
    $fileUrl = ($isEdit && $announcement->lampiran)
        ? (str_starts_with($announcement->lampiran, 'dokumen/') ? asset($announcement->lampiran) : asset('storage/' . ltrim($announcement->lampiran, '/')))
        : null;
    $canPublish = auth()->user()?->can('pengumuman.terbitkan') ?? false;
@endphp

<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    <div class="space-y-5 rounded-lg border border-border bg-surface-card p-6 shadow-card lg:col-span-8">
        <div class="space-y-1.5">
            <label for="judul" class="block font-label text-label-md text-on-surface">Judul Pengumuman <span class="text-danger">*</span></label>
            <input id="judul" type="text" name="judul" value="{{ old('judul', $announcement->judul ?? '') }}" required class="uia-input" placeholder="Masukkan judul pengumuman">
            @error('judul') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-1.5">
            <label for="isi" class="block font-label text-label-md text-on-surface">Isi Pengumuman <span class="text-danger">*</span></label>
            <textarea id="isi" name="isi" rows="9" required class="uia-input" placeholder="Tuliskan rincian pengumuman resmi...">{{ old('isi', $announcement->isi ?? '') }}</textarea>
            @error('isi') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="space-y-5 lg:col-span-4">
        <div class="space-y-4 rounded-lg border border-border bg-surface-card p-6 shadow-card">
            <h2 class="border-b border-border pb-3 font-title text-title-md text-on-surface">Masa Berlaku &amp; Status</h2>

            <div class="space-y-1.5">
                <label for="tanggal_terbit" class="block font-label text-label-md text-on-surface">Tanggal Terbit <span class="text-danger">*</span></label>
                <input id="tanggal_terbit" type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', isset($announcement) ? $announcement->tanggal_terbit?->toDateString() : now()->toDateString()) }}" required class="uia-input tabular-nums">
                @error('tanggal_terbit') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="tanggal_berakhir" class="block font-label text-label-md text-on-surface">Tanggal Berakhir (Opsional)</label>
                <input id="tanggal_berakhir" type="date" name="tanggal_berakhir" value="{{ old('tanggal_berakhir', isset($announcement) ? $announcement->tanggal_berakhir?->toDateString() : '') }}" class="uia-input tabular-nums">
                @error('tanggal_berakhir') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
            </div>

            @if ($canPublish)
                <div class="space-y-1.5">
                    <label for="status" class="block font-label text-label-md text-on-surface">Status Publikasi</label>
                    <select id="status" name="status" class="uia-select">
                        <option value="draft" @selected(old('status', $announcement->status ?? 'draft') === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $announcement->status ?? 'draft') === 'published')>Published</option>
                    </select>
                </div>
            @else
                <div class="rounded-md border border-accent/40 bg-soft-gold px-4 py-3 text-body-sm text-on-soft-gold">
                    Sebagai <strong>Editor</strong>, pengumuman terkunci berstatus <strong>Draft</strong> dan hanya dapat diterbitkan oleh <em>Super Admin</em>.
                </div>
            @endif
        </div>

        <div class="space-y-3 rounded-lg border border-border bg-surface-card p-6 shadow-card">
            <label for="lampiran" class="block font-label text-label-md text-on-surface">Lampiran Berkas (Opsional)</label>
            <input id="lampiran" type="file" name="lampiran" accept=".pdf,.doc,.docx" class="block w-full rounded-control border border-border bg-surface p-2 text-body-sm text-on-surface file:mr-3 file:rounded-sm file:border-0 file:bg-primary file:px-3 file:py-1.5 file:font-label file:text-label-sm file:text-white hover:file:bg-primary-hover">
            <p class="text-label-sm text-on-surface-secondary">Format PDF, DOC, atau DOCX. Ukuran maksimal 5 MB.</p>
            @error('lampiran') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror

            @if ($fileUrl)
                <div class="space-y-2 rounded-control border border-border bg-surface p-3 text-label-sm">
                    <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer" class="block truncate font-semibold text-primary hover:underline">
                        Lampiran saat ini: {{ basename($announcement->lampiran) }}
                    </a>
                    <label class="inline-flex items-center gap-2 text-danger">
                        <input type="checkbox" name="hapus_lampiran" value="1" class="rounded border-border text-danger focus:ring-danger/30">
                        <span>Hapus lampiran ini</span>
                    </label>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.announcements.index') }}" class="uia-btn-outline">Batal</a>
    <button type="submit" class="uia-btn-primary">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}
    </button>
</div>
