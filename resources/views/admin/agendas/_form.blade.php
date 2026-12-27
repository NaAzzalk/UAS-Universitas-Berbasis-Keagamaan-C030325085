@php
    $isEdit = isset($agenda);
    $currentImage = ($isEdit && $agenda->gambar)
        ? (str_starts_with($agenda->gambar, 'images/') ? asset($agenda->gambar) : asset('storage/' . ltrim($agenda->gambar, '/')))
        : null;
    $canPublish = auth()->user()?->can('agenda.terbitkan') ?? false;
@endphp

<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    {{-- Kolom Kiri: Info Kegiatan & Deskripsi --}}
    <div class="space-y-5 rounded-lg border border-border bg-surface-card p-6 shadow-card lg:col-span-7">
        <h2 class="border-b border-border pb-3 font-title text-title-md text-on-surface">Informasi Kegiatan</h2>

        <div class="space-y-1.5">
            <label for="judul" class="block font-label text-label-md text-on-surface">Judul Agenda <span class="text-danger">*</span></label>
            <input id="judul" type="text" name="judul" value="{{ old('judul', $agenda->judul ?? '') }}" required class="uia-input" placeholder="Contoh: Kajian Tafsir Tematik: Etika Digital">
            @error('judul') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="space-y-1.5">
                <label for="jenis" class="block font-label text-label-md text-on-surface">Jenis <span class="text-danger">*</span></label>
                <select id="jenis" name="jenis" required class="uia-select">
                    @foreach (['Agenda Kajian', 'Jadwal Kegiatan'] as $j)
                        <option value="{{ $j }}" @selected(old('jenis', $agenda->jenis ?? 'Agenda Kajian') === $j)>{{ $j }}</option>
                    @endforeach
                </select>
                @error('jenis') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="kategori" class="block font-label text-label-md text-on-surface">Kategori <span class="text-danger">*</span></label>
                <input id="kategori" type="text" name="kategori" value="{{ old('kategori', $agenda->kategori ?? 'Kajian') }}" required class="uia-input" placeholder="Kajian / Seminar / Kegiatan Kampus">
                @error('kategori') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-1.5">
            <label for="pemateri" class="block font-label text-label-md text-on-surface">Pemateri / Penanggung Jawab <span class="text-danger">*</span></label>
            <input id="pemateri" type="text" name="pemateri" value="{{ old('pemateri', $agenda->pemateri ?? '') }}" required class="uia-input" placeholder="Dr. KH. ...">
            @error('pemateri') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-1.5">
            <label for="deskripsi" class="block font-label text-label-md text-on-surface">Deskripsi / Rincian Materi <span class="text-danger">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="6" required class="uia-input" placeholder="Tuliskan rincian materi, peserta sasaran, atau susunan singkat acara...">{{ old('deskripsi', $agenda->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-1.5">
            <label for="link" class="block font-label text-label-md text-on-surface">Tautan Pendaftaran / Streaming (Opsional)</label>
            <input id="link" type="url" name="link" value="{{ old('link', $agenda->link ?? '') }}" class="uia-input" placeholder="https://zoom.us/...">
            @error('link') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>
    </div>

    {{-- Kolom Kanan: Jadwal, Lokasi, Poster & Publikasi --}}
    <div class="space-y-5 lg:col-span-5">
        <div class="space-y-4 rounded-lg border border-border bg-surface-card p-6 shadow-card">
            <h2 class="border-b border-border pb-3 font-title text-title-md text-on-surface">Jadwal &amp; Lokasi</h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="tanggal_mulai" class="block font-label text-label-md text-on-surface">Tanggal Mulai <span class="text-danger">*</span></label>
                    <input id="tanggal_mulai" type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', isset($agenda) ? $agenda->tanggal_mulai?->toDateString() : '') }}" required class="uia-input tabular-nums">
                    @error('tanggal_mulai') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="tanggal_selesai" class="block font-label text-label-md text-on-surface">Tanggal Selesai</label>
                    <input id="tanggal_selesai" type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', isset($agenda) ? $agenda->tanggal_selesai?->toDateString() : '') }}" class="uia-input tabular-nums">
                    @error('tanggal_selesai') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="jam_mulai" class="block font-label text-label-md text-on-surface">Jam Mulai <span class="text-danger">*</span></label>
                    <input id="jam_mulai" type="time" name="jam_mulai" value="{{ old('jam_mulai', isset($agenda) ? substr((string) $agenda->jam_mulai, 0, 5) : '09:00') }}" required class="uia-input tabular-nums">
                    @error('jam_mulai') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="jam_selesai" class="block font-label text-label-md text-on-surface">Jam Selesai <span class="text-danger">*</span></label>
                    <input id="jam_selesai" type="time" name="jam_selesai" value="{{ old('jam_selesai', isset($agenda) ? substr((string) $agenda->jam_selesai, 0, 5) : '11:00') }}" required class="uia-input tabular-nums">
                    @error('jam_selesai') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="lokasi" class="block font-label text-label-md text-on-surface">Lokasi <span class="text-danger">*</span></label>
                <input id="lokasi" type="text" name="lokasi" value="{{ old('lokasi', $agenda->lokasi ?? '') }}" required class="uia-input" placeholder="Masjid Kampus / Auditorium / Zoom">
                @error('lokasi') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="kuota" class="block font-label text-label-md text-on-surface">Kuota Peserta <span class="text-danger">*</span></label>
                    <input id="kuota" type="number" min="0" name="kuota" value="{{ old('kuota', $agenda->kuota ?? 100) }}" required class="uia-input tabular-nums">
                    @error('kuota') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="urutan" class="block font-label text-label-md text-on-surface">Urutan Tampil</label>
                    <input id="urutan" type="number" min="1" name="urutan" value="{{ old('urutan', $agenda->urutan ?? 1) }}" class="uia-input tabular-nums">
                    @error('urutan') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="status_acara" class="block font-label text-label-md text-on-surface">Status Acara <span class="text-danger">*</span></label>
                <select id="status_acara" name="status_acara" required class="uia-select">
                    @foreach (['Akan Datang', 'Berlangsung', 'Selesai'] as $st)
                        <option value="{{ $st }}" @selected(old('status_acara', $agenda->status_acara ?? 'Akan Datang') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
                @error('status_acara') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="rounded-lg border border-border bg-surface-card p-6 shadow-card">
            <x-image-preview name="gambar" label="Poster Agenda (Opsional)" :current="$currentImage" />
        </div>

        <div class="space-y-4 rounded-lg border border-border bg-surface-card p-6 shadow-card">
            <h2 class="border-b border-border pb-3 font-title text-title-md text-on-surface">Publikasi</h2>

            @if ($canPublish)
                <div class="space-y-1.5">
                    <label for="publikasi" class="block font-label text-label-md text-on-surface">Status Publikasi</label>
                    <select id="publikasi" name="publikasi" class="uia-select">
                        <option value="Draft" @selected(old('publikasi', $agenda->publikasi ?? 'Draft') === 'Draft')>Draft</option>
                        <option value="Published" @selected(old('publikasi', $agenda->publikasi ?? 'Draft') === 'Published')>Published</option>
                    </select>
                </div>

                <div class="flex flex-col gap-3 pt-1">
                    <x-toggle name="is_active" :checked="old('is_active', $agenda->is_active ?? false)" label="Tampilkan di Halaman Publik" />
                    <x-toggle name="is_featured" :checked="old('is_featured', $agenda->is_featured ?? false)" label="Tandai sebagai Sorotan (Featured)" />
                </div>
            @else
                <div class="rounded-md border border-accent/40 bg-soft-gold px-4 py-3 text-body-sm text-on-soft-gold">
                    Sebagai <strong>Editor</strong>, agenda otomatis tersimpan sebagai <strong>Draft</strong> dan menunggu peninjauan <em>Super Admin</em> untuk diterbitkan.
                </div>
            @endif
        </div>
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.agendas.index') }}" class="uia-btn-outline">Batal</a>
    <button type="submit" class="uia-btn-primary">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Agenda' }}
    </button>
</div>
