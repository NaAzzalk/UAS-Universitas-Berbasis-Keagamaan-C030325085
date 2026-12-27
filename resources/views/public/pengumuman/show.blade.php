@extends('layouts.public')

@section('title', $announcement['judul'])

@php
    $tglTerbit = \Illuminate\Support\Carbon::parse($announcement['tanggal_terbit'])->locale('id')->translatedFormat('d F Y');
    $tglBerakhir = \Illuminate\Support\Carbon::parse($announcement['tanggal_berakhir'])->locale('id')->translatedFormat('d F Y');
@endphp

@section('content')
    <section class="relative overflow-hidden bg-primary py-10 text-white sm:py-12">
        <x-watermark size="lg" position="top-right" opacity="opacity-[0.06]" />
        <div class="uia-container relative z-10 space-y-2.5">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-label-sm text-white/75">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('pengumuman.index') }}" class="hover:text-white">Pengumuman</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-white">Detail</span>
            </nav>

            <h1 class="max-w-3xl font-display text-display-lg-mobile font-bold text-white sm:text-headline-lg">
                {{ $announcement['judul'] }}
            </h1>
            <p class="text-body-sm text-white/80 tabular-nums">
                Diterbitkan {{ $tglTerbit }} • Berlaku hingga {{ $tglBerakhir }}
            </p>
        </div>
    </section>

    <section class="py-10 sm:py-14">
        <div class="uia-container grid grid-cols-1 gap-8 lg:grid-cols-12">
            <article class="space-y-6 rounded-lg border border-border border-t-4 border-t-accent bg-surface-card p-6 shadow-card sm:p-8 lg:col-span-8">
                <div class="space-y-4 text-body-lg leading-relaxed text-on-surface-secondary">
                    @foreach ($announcement['isi'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                @if (! empty($announcement['lampiran']))
                    <div class="flex flex-col gap-4 rounded-md border border-border bg-surface p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-rose-50 text-danger" aria-hidden="true">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                            </span>
                            <div>
                                <p class="font-label text-label-md text-on-surface">{{ $announcement['nama_lampiran'] ?? 'Dokumen Lampiran.pdf' }}</p>
                                <p class="text-label-sm text-on-surface-secondary">Berkas Lampiran Resmi (PDF)</p>
                            </div>
                        </div>

                        <a
                            href="{{ $announcement['lampiran'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            download
                            class="uia-btn-primary whitespace-nowrap px-4 py-2 text-label-md"
                        >
                            Unduh Lampiran
                        </a>
                    </div>
                @endif

                <div class="border-t border-border pt-4">
                    <a href="{{ route('pengumuman.index') }}" class="font-label text-label-md text-primary hover:text-primary-hover">
                        ← Kembali ke Daftar Pengumuman
                    </a>
                </div>
            </article>

            <aside class="lg:col-span-4">
                <div class="rounded-lg border border-border bg-surface-card p-6 shadow-card">
                    <h2 class="mb-4 border-b border-border pb-3 font-title text-title-md text-on-surface">Pengumuman Lainnya</h2>
                    <div class="divide-y divide-border">
                        @foreach ($others as $other)
                            <x-card.pengumuman :item="$other" />
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
