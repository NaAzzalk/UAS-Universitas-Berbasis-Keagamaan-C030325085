@extends('layouts.public')

@section('title', 'Beranda')
@section('description', 'Portal Resmi Universitas Islam Al-Hikmah (UIA) — Membina Ilmu, Meneguhkan Adab, Mencerahkan Peradaban.')

@section('content')
    {{-- 1. Hero Slider Otomatis --}}
    <section
        x-data="uiaHeroSlider({{ $heroSlides->count() }}, 6000)"
        @mouseenter="paused = true"
        @mouseleave="paused = false"
        aria-label="Sorotan Utama Universitas Islam Al-Hikmah"
        class="relative h-[430px] overflow-hidden bg-primary sm:h-[520px] lg:h-[560px]"
    >
        @foreach ($heroSlides as $idx => $slide)
            <div
                x-show="active === {{ $idx }}"
                x-transition:enter="transition ease-surface-enter duration-500"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-state-change duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @if ($idx > 0) x-cloak @endif
                class="absolute inset-0"
            >
                <img
                    src="{{ $slide['gambar'] }}"
                    alt="{{ $slide['judul'] }}"
                    @if ($idx > 0) loading="lazy" @endif
                    class="h-full w-full object-cover"
                >
                {{-- Overlay emerald gelap agar teks tetap kontras tinggi --}}
                <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/80 to-primary/45" aria-hidden="true">
                <x-watermark size="lg" position="top-right" opacity="opacity-[0.06]" />

                <div class="uia-container relative z-10 flex h-full items-center">
                    <div class="max-w-2xl space-y-4 sm:space-y-5">
                        <p class="font-label text-label-sm uppercase tracking-widest text-accent sm:text-label-md">
                            {{ $slide['eyebrow'] }}
                        </p>

                        @if ($idx === 0)
                            <h1 class="font-display text-display-lg-mobile font-bold text-white sm:text-display-lg">
                                {{ $slide['judul'] }}
                            </h1>
                        @else
                            <h2 class="font-display text-display-lg-mobile font-bold text-white sm:text-display-lg">
                                {{ $slide['judul'] }}
                            </h2>
                        @endif

                        <p class="max-w-xl text-body-md text-white/90 sm:text-body-lg">
                            {{ $slide['subjudul'] }}
                        </p>

                        <div class="flex flex-col gap-2.5 pt-2 sm:flex-row sm:items-center sm:gap-3">
                            <a href="{{ $slide['tautan_tombol'] }}" class="uia-btn-accent justify-center">
                                <span>{{ $slide['teks_tombol'] }}</span>
                                <span aria-hidden="true">→</span>
                            </a>
                            <a
                                href="{{ $slide['tautan_tombol_sekunder'] }}"
                                class="inline-flex items-center justify-center gap-2 rounded-control border border-white/60 bg-white/10 px-5 py-2.5 font-label text-label-lg text-white backdrop-blur-sm transition-colors hover:bg-white/20"
                            >
                                {{ $slide['teks_tombol_sekunder'] }}
                            </a>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        @endforeach

        {{-- Tombol navigasi kiri/kanan (desktop) --}}
        @if ($heroSlides->count() > 1)
            <button
                type="button"
                @click="prev()"
                aria-label="Slide sebelumnya"
                class="hidden h-10 w-10 items-center justify-center rounded-full border border-white/30 bg-slate-950/25 text-white backdrop-blur-sm transition-colors hover:bg-white/20 lg:flex lg:absolute lg:top-1/2 lg:left-6 lg:z-20 lg:-translate-y-1/2"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </button>
            <button
                type="button"
                @click="next()"
                aria-label="Slide berikutnya"
                class="hidden h-10 w-10 items-center justify-center rounded-full border border-white/30 bg-slate-950/25 text-white backdrop-blur-sm transition-colors hover:bg-white/20 lg:flex lg:absolute lg:top-1/2 lg:right-6 lg:z-20 lg:-translate-y-1/2"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </button>

            {{-- Indikator titik --}}
            <div class="absolute inset-x-0 bottom-5 z-20 flex items-center justify-center gap-2">
                @foreach ($heroSlides as $idx => $slide)
                    <button
                        type="button"
                        @click="goTo({{ $idx }})"
                        :aria-label="'Tampilkan slide ' + ({{ $idx }} + 1)"
                        :class="active === {{ $idx }} ? 'w-7 bg-accent' : 'w-2.5 bg-white/50 hover:bg-white/80'"
                        class="h-2.5 rounded-full transition-all duration-surface-enter"
                    ></button>
                @endforeach
            </div>
        @endif
    </section>

    {{-- 2. Sambutan Pimpinan (2 kolom + modal detail lengkap) --}}
    <section
        id="profil"
        x-data="{ modalSambutan: false }"
        x-on:keydown.escape.window="modalSambutan = false"
        class="py-12 sm:py-16"
    >
        <div class="uia-container">
            <div class="relative overflow-hidden rounded-lg border border-border bg-surface-card p-6 shadow-card sm:p-8 lg:p-10">
                <x-watermark size="md" position="bottom-right" opacity="opacity-[0.04]" class="!text-primary" />

                <div class="relative z-10 grid grid-cols-1 items-center gap-6 md:grid-cols-12 md:gap-10">
                    {{-- Potret Rektor berbingkai emas --}}
                    <div class="flex justify-center md:col-span-4">
                        <div class="relative">
                            <div class="absolute -inset-2 rounded-full bg-soft-gold md:rounded-lg md:bg-accent/20" aria-hidden="true"></div>
                            <img
                                src="{{ $leaderMessage['foto'] }}"
                                alt="{{ $leaderMessage['nama_pimpinan'] }}"
                                loading="lazy"
                                class="relative h-36 w-36 rounded-full border-4 border-accent object-cover shadow-card sm:h-44 sm:w-44 md:h-72 md:w-64 md:rounded-lg md:border-2 md:border-accent/60"
                            >
                        </div>
                    </div>

                    {{-- Teks Sambutan --}}
                    <div class="space-y-4 text-center md:col-span-8 md:text-left">
                        <p class="font-label text-label-md uppercase tracking-wider text-primary">
                            Sambutan Rektor
                        </p>
                        <h2 class="font-headline text-headline-lg-mobile font-bold text-on-surface sm:text-headline-lg">
                            {{ $leaderMessage['judul'] }}
                        </h2>
                        <blockquote class="font-headline text-body-lg italic leading-relaxed text-on-surface-secondary">
                            “{{ $leaderMessage['kutipan'] }}”
                        </blockquote>

                        <div class="flex flex-col items-center justify-between gap-3 border-t border-border pt-4 sm:flex-row md:items-end">
                            <div>
                                <p class="font-title text-title-sm font-bold text-on-surface">{{ $leaderMessage['nama_pimpinan'] }}</p>
                                <p class="text-body-sm text-on-surface-secondary">{{ $leaderMessage['jabatan'] }}</p>
                            </div>
                            <button
                                type="button"
                                @click="modalSambutan = true"
                                class="inline-flex items-center gap-1 whitespace-nowrap font-label text-label-lg text-primary transition-colors hover:text-primary-hover"
                            >
                                Selengkapnya
                                <span aria-hidden="true">→</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Sambutan Lengkap --}}
        <div
            x-show="modalSambutan"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-sambutan-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div @click="modalSambutan = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px]"></div>
            <div class="relative z-10 max-h-[85vh] w-full max-w-2xl overflow-y-auto rounded-lg border border-border bg-surface-card p-6 shadow-xl sm:p-8">
                <div class="flex items-start justify-between gap-4 border-b border-border pb-4">
                    <div>
                        <p class="font-label text-label-sm uppercase tracking-wider text-primary">Sambutan Lengkap</p>
                        <h3 id="modal-sambutan-title" class="mt-1 font-headline text-headline-sm font-bold text-on-surface">
                            {{ $leaderMessage['judul'] }}
                        </h3>
                    </div>
                    <button
                        type="button"
                        @click="modalSambutan = false"
                        aria-label="Tutup sambutan"
                        class="rounded-control p-1.5 text-on-surface-secondary hover:bg-surface hover:text-on-surface"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mt-5 space-y-4 text-body-md leading-relaxed text-on-surface-secondary">
                    @foreach ($leaderMessage['isi_sambutan'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="mt-6 flex items-center justify-between border-t border-border pt-4">
                    <div>
                        <p class="font-title text-title-sm font-bold text-on-surface">{{ $leaderMessage['nama_pimpinan'] }}</p>
                        <p class="text-label-sm text-on-surface-secondary">{{ $leaderMessage['jabatan'] }}</p>
                    </div>
                    <button type="button" @click="modalSambutan = false" class="uia-btn-primary px-4 py-2 text-label-md">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Sorotan Agenda Kajian & Jadwal Kegiatan (#fef9ee) --}}
    <section
        id="agenda"
        x-data="{ activeTab: 'semua' }"
        class="border-y border-accent/20 bg-soft-gold py-12 sm:py-16"
    >
        <div class="uia-container space-y-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <x-section-heading
                    eyebrow="Jadwal Terdekat"
                    title="Highlight Agenda Kajian"
                />

                {{-- Filter tab cepat (geser horizontal di mobile) --}}
                <div class="no-scrollbar flex items-center gap-2 overflow-x-auto pb-1" role="tablist" aria-label="Filter jenis agenda">
                    @foreach ([
                        ['key' => 'semua', 'label' => 'Semua'],
                        ['key' => 'Agenda Kajian', 'label' => 'Agenda Kajian'],
                        ['key' => 'Jadwal Kegiatan', 'label' => 'Jadwal Kegiatan'],
                    ] as $tab)
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(activeTab === '{{ $tab['key'] }}').toString()"
                            @click="activeTab = '{{ $tab['key'] }}'"
                            :class="activeTab === '{{ $tab['key'] }}'
                                ? 'bg-primary text-white border-primary shadow-sm'
                                : 'bg-surface-card text-on-surface-secondary border-border hover:border-primary/40 hover:text-primary'"
                            class="whitespace-nowrap rounded-full border px-4 py-1.5 font-label text-label-md transition-colors ease-state-change"
                        >
                            {{ $tab['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                @foreach ($agendas->take(6) as $agenda)
                    <div x-show="activeTab === 'semua' || activeTab === @js($agenda['jenis'])">
                        <x-card.agenda :item="$agenda" variant="compact" />
                    </div>
                @endforeach
            </div>

            <div class="flex justify-center pt-2">
                <a href="{{ route('agenda.index') }}" class="uia-btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                    <span>Lihat Kalender &amp; Semua Agenda</span>
                </a>
            </div>
        </div>
    </section>

    {{-- 4. Berita Terkini & Pengumuman Resmi (Grid 8/4) --}}
    <section id="berita" class="py-12 sm:py-16">
        <div class="uia-container grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-8">
            {{-- Kiri 8 kolom: Berita --}}
            <div class="space-y-6 lg:col-span-8">
                <x-section-heading eyebrow="Kabar Kampus" title="Berita Terkini">
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1 whitespace-nowrap font-label text-label-md text-primary transition-colors hover:text-primary-hover">
                        Semua Berita <span aria-hidden="true">→</span>
                    </a>
                </x-section-heading>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:gap-6">
                    @foreach ($news as $article)
                        <x-card.berita :item="$article" />
                    @endforeach
                </div>
            </div>

            {{-- Kanan 4 kolom: Pengumuman --}}
            <aside id="pengumuman" class="lg:col-span-4">
                <div class="rounded-lg border border-border border-t-4 border-t-accent bg-surface-card p-6 shadow-card">
                    <div class="mb-4 flex items-center justify-between gap-2 border-b border-border pb-3">
                        <h2 class="font-headline text-headline-sm font-bold text-on-surface">Pengumuman</h2>
                        <svg class="h-5 w-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                        </svg>
                    </div>

                    <div class="divide-y divide-border">
                        @foreach ($announcements as $announcement)
                            <x-card.pengumuman :item="$announcement" />
                        @endforeach
                    </div>

                    <div class="mt-4 border-t border-border pt-4">
                        <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary transition-colors hover:text-primary-hover">
                            Arsip Pengumuman <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    {{-- 5. Visi, Misi & Tujuan (2 kolom) --}}
    <section class="py-12 sm:py-16">
        <div class="uia-container grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Kartu Visi (#064e3b + watermark) --}}
            <div class="relative flex flex-col justify-center overflow-hidden rounded-lg bg-primary p-7 text-white shadow-card sm:p-10 lg:col-span-5">
                <x-watermark size="md" position="bottom-right" opacity="opacity-[0.06]" />
                <div class="relative z-10 space-y-4">
                    <p class="inline-block border-b-2 border-accent pb-1 font-label text-label-md uppercase tracking-widest text-accent">
                        Visi
                    </p>
                    <p class="font-headline text-headline-sm font-semibold leading-snug text-white sm:text-headline-md">
                        “{{ $visionMissions['visi'] }}”
                    </p>
                </div>
            </div>

            {{-- Kartu Misi & Tujuan --}}
            <div class="rounded-lg border border-border bg-surface-card p-7 shadow-card sm:p-10 lg:col-span-7">
                <p class="font-label text-label-md uppercase tracking-wider text-primary">Misi &amp; Tujuan</p>
                <h2 class="mt-1 font-headline text-headline-sm font-bold text-on-surface sm:text-headline-md">
                    Pilar Pengabdian Universitas
                </h2>

                <ol class="mt-5 space-y-3.5">
                    @foreach ($visionMissions['misi'] as $index => $misi)
                        <li class="flex items-start gap-3.5">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-accent font-label text-label-sm font-bold text-on-accent tabular-nums">
                                {{ $index + 1 }}
                            </span>
                            <span class="pt-0.5 text-body-md text-on-surface-secondary">{{ $misi }}</span>
                        </li>
                    @endforeach
                </ol>

                @if (! empty($visionMissions['tujuan']))
                    <div class="mt-6 border-t border-border pt-5">
                        <p class="mb-2.5 font-label text-label-sm uppercase tracking-wider text-on-surface-secondary">Tujuan Strategis</p>
                        <ul class="space-y-2 text-body-sm text-on-surface-secondary">
                            @foreach ($visionMissions['tujuan'] as $tujuan)
                                <li class="flex items-start gap-2.5">
                                    <svg class="mt-1 h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                    <span>{{ $tujuan }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 6. Program Studi Unggulan (4 kolom desktop / 2 kolom mobile) --}}
    <section id="program-studi" class="py-12 sm:py-16">
        <div class="uia-container space-y-6">
            <x-section-heading eyebrow="Pilihan Akademik" title="Program Studi Unggulan">
                <a href="{{ route('prodi.index') }}" class="inline-flex items-center gap-1 whitespace-nowrap font-label text-label-md text-primary transition-colors hover:text-primary-hover">
                    Lihat Semua Program <span aria-hidden="true">→</span>
                </a>
            </x-section-heading>

            <div class="grid grid-cols-2 gap-3.5 sm:gap-5 lg:grid-cols-4 lg:gap-6">
                @foreach ($studyPrograms as $program)
                    <x-card.prodi :item="$program" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Fasilitas Kampus Terpadu (4 kolom desktop / 2 kolom mobile) --}}
    <section id="fasilitas" class="py-12 sm:py-16">
        <div class="uia-container space-y-6">
            <x-section-heading eyebrow="Lingkungan Belajar" title="Fasilitas Kampus Terpadu" />

            <div class="grid grid-cols-2 gap-3.5 sm:gap-5 lg:grid-cols-4 lg:gap-6">
                @foreach ($facilities as $facility)
                    <x-card.fasilitas :item="$facility" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. Testimoni (#ecfdf5) --}}
    <section class="border-t border-primary/10 bg-soft-emerald py-12 sm:py-16">
        <div class="uia-container space-y-8">
            <x-section-heading
                eyebrow="Suara Sivitas & Mitra"
                title="Testimoni Tentang UIA"
                align="center"
            />

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3 lg:gap-6">
                @foreach ($testimonials as $testimonial)
                    <x-card.testimoni :item="$testimonial" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
