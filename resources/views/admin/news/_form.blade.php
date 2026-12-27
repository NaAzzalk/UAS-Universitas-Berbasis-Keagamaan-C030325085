@php
    $isEdit = isset($news);
    $currentImage = ($isEdit && $news->gambar_sampul)
        ? (str_starts_with($news->gambar_sampul, 'images/') ? asset($news->gambar_sampul) : asset('storage/' . ltrim($news->gambar_sampul, '/')))
        : null;
    $canPublish = auth()->user()?->can('berita.terbitkan') ?? false;
@endphp

<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    <div class="space-y-5 rounded-lg border border-border bg-surface-card p-6 shadow-card lg:col-span-8">
        <div class="space-y-1.5">
            <label for="judul" class="block font-label text-label-md text-on-surface">Judul Berita <span class="text-danger">*</span></label>
            <input id="judul" type="text" name="judul" value="{{ old('judul', $news->judul ?? '') }}" required class="uia-input" placeholder="Masukkan judul berita">
            @error('judul') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-1.5">
            <label for="ringkasan" class="block font-label text-label-md text-on-surface">Ringkasan <span class="text-danger">*</span></label>
            <textarea id="ringkasan" name="ringkasan" rows="3" required class="uia-input" placeholder="Ringkasan singkat yang tampil pada kartu berita...">{{ old('ringkasan', $news->ringkasan ?? '') }}</textarea>
            @error('ringkasan') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-1.5">
            <label for="isi" class="block font-label text-label-md text-on-surface">Isi Artikel <span class="text-danger">*</span></label>
            <textarea id="isi" name="isi" rows="10" required class="uia-input" placeholder="Pisahkan antar paragraf dengan baris kosong...">{{ old('isi', $news->isi ?? '') }}</textarea>
            @error('isi') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="space-y-5 lg:col-span-4">
        <div class="space-y-4 rounded-lg border border-border bg-surface-card p-6 shadow-card">
            <h2 class="border-b border-border pb-3 font-title text-title-md text-on-surface">Metadata &amp; Publikasi</h2>

            <div class="space-y-1.5">
                <label for="kategori" class="block font-label text-label-md text-on-surface">Kategori <span class="text-danger">*</span></label>
                <input id="kategori" type="text" name="kategori" value="{{ old('kategori', $news->kategori ?? 'Berita Kampus') }}" required class="uia-input">
                @error('kategori') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
            </div>

            @if ($canPublish)
                <div class="space-y-1.5">
                    <label for="status" class="block font-label text-label-md text-on-surface">Status Publikasi</label>
                    <select id="status" name="status" class="uia-select">
                        <option value="draft" @selected(old('status', $news->status ?? 'draft') === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $news->status ?? 'draft') === 'published')>Published</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="tanggal_terbit" class="block font-label text-label-md text-on-surface">Tanggal Terbit</label>
                    <input id="tanggal_terbit" type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', isset($news) ? $news->tanggal_terbit?->toDateString() : '') }}" class="uia-input tabular-nums">
                    @error('tanggal_terbit') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
                </div>
            @else
                <div class="rounded-md border border-accent/40 bg-soft-gold px-4 py-3 text-body-sm text-on-soft-gold">
                    Sebagai <strong>Editor</strong>, berita terkunci berstatus <strong>Draft</strong> dan hanya dapat diterbitkan oleh <em>Super Admin</em>.
                </div>
            @endif
        </div>

        <div class="rounded-lg border border-border bg-surface-card p-6 shadow-card">
            <x-image-preview name="gambar_sampul" label="Gambar Sampul" :current="$currentImage" />
        </div>
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.news.index') }}" class="uia-btn-outline">Batal</a>
    <button type="submit" class="uia-btn-primary">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}
    </button>
</div>
