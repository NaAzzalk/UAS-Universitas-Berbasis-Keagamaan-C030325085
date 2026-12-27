@extends('layouts.public')

@section('title', 'Pengumuman Resmi')
@section('description', 'Arsip pengumuman resmi, surat edaran akademik, dan lampiran dokumen Universitas Islam Al-Hikmah.')

@section('content')
    <section class="relative overflow-hidden bg-primary py-10 text-white sm:py-12">
        <x-watermark size="lg" position="top-right" opacity="opacity-[0.06]" />
        <div class="uia-container relative z-10 space-y-2.5">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-label-sm text-white/75">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-white">Pengumuman</span>
            </nav>
            <h1 class="font-display text-display-lg-mobile font-bold text-white sm:text-headline-lg">
                Pengumuman Resmi
            </h1>
            <p class="max-w-2xl text-body-md text-white/85">
                Informasi akademik, beasiswa, dan edaran layanan resmi lengkap dengan tautan unduh lampiran.
            </p>
        </div>
    </section>

    <section class="py-10 sm:py-14">
        <div class="uia-container max-w-4xl space-y-6">
            <form method="GET" action="{{ route('pengumuman.index') }}" class="flex flex-col gap-3 rounded-lg border border-border bg-surface-card p-4 shadow-card sm:flex-row">
                <input
                    type="search"
                    name="q"
                    value="{{ $q }}"
                    placeholder="Cari pengumuman resmi..."
                    aria-label="Cari pengumuman"
                    class="uia-input flex-1"
                >
                <div class="flex items-center gap-2">
                    <button type="submit" class="uia-btn-primary px-5 py-2.5 text-label-md">Cari</button>
                    @if ($q !== '')
                        <a href="{{ route('pengumuman.index') }}" class="uia-btn-outline px-4 py-2.5 text-label-md">Reset</a>
                    @endif
                </div>
            </form>

            @if ($announcements->isEmpty())
                <x-empty-state
                    title="Pengumuman Tidak Ditemukan"
                    description="Belum ada pengumuman yang cocok dengan kata kunci pencarian Anda."
                >
                    <a href="{{ route('pengumuman.index') }}" class="uia-btn-primary">Tampilkan Semua</a>
                </x-empty-state>
            @else
                <div class="divide-y divide-border rounded-lg border border-border border-t-4 border-t-accent bg-surface-card px-6 py-2 shadow-card">
                    @foreach ($announcements as $item)
                        @php
                            $tglTerbit = \Illuminate\Support\Carbon::parse($item['tanggal_terbit'])->locale('id')->translatedFormat('d M Y');
                            $tglBerakhir = \Illuminate\Support\Carbon::parse($item['tanggal_berakhir'])->locale('id')->translatedFormat('d M Y');
                        @endphp
                        <article class="flex flex-col gap-4 py-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2 text-label-sm text-on-surface-secondary tabular-nums">
                                    <span>Terbit: {{ $tglTerbit }}</span>
                                    <span aria-hidden="true">•</span>
                                    <span>Berlaku s.d. {{ $tglBerakhir }}</span>
                                </div>
                                <h2 class="font-title text-title-md text-on-surface">
                                    <a href="{{ route('pengumuman.show', $item['slug']) }}" class="transition-colors hover:text-primary">
                                        {{ $item['judul'] }}
                                    </a>
                                </h2>
                                <p class="text-body-sm text-on-surface-secondary line-clamp-2">{{ $item['isi'][0] }}</p>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                @if (! empty($item['lampiran']))
                                    <a
                                        href="{{ $item['lampiran'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-control border border-danger/25 bg-rose-50 px-3 py-2 font-label text-label-sm text-danger transition-colors hover:bg-danger hover:text-white"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                        </svg>
                                        <span>Lampiran PDF</span>
                                    </a>
                                @endif
                                <a href="{{ route('pengumuman.show', $item['slug']) }}" class="uia-btn-outline whitespace-nowrap px-3.5 py-2 text-label-sm">
                                    Detail →
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
