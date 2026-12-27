@extends('layouts.public')

@section('title', $agenda['judul'])
@section('description', $agenda['deskripsi'])

@php
    $tglLengkap = \Illuminate\Support\Carbon::parse($agenda['tanggal'])->locale('id')->translatedFormat('l, d F Y');
    $mulai = str_replace(':', '.', $agenda['jam_mulai']);
    $selesai = str_replace(':', '.', $agenda['jam_selesai']);
@endphp

@section('content')
    <section class="relative overflow-hidden bg-primary py-10 text-white sm:py-12">
        <x-watermark size="lg" position="top-right" opacity="opacity-[0.06]" />
        <div class="uia-container relative z-10 space-y-3">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-label-sm text-white/75">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('agenda.index') }}" class="hover:text-white">Agenda Kajian</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-white">Detail</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                <x-badge-status :status="$agenda['kategori']" :label="$agenda['kategori']" />
                <x-badge-status :status="$agenda['status_acara']" />
            </div>

            <h1 class="max-w-3xl font-display text-display-lg-mobile font-bold text-white sm:text-headline-lg">
                {{ $agenda['judul'] }}
            </h1>
        </div>
    </section>

    <section class="py-10 sm:py-14">
        <div class="uia-container grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Konten Utama --}}
            <div class="space-y-6 lg:col-span-8">
                <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
                    <div class="aspect-video w-full overflow-hidden bg-soft-emerald">
                        <img
                            src="{{ $agenda['gambar'] }}"
                            alt="{{ $agenda['judul'] }}"
                            class="h-full w-full object-cover"
                        >
                    </div>

                    <div class="space-y-5 p-6 sm:p-8">
                        <div>
                            <h2 class="font-headline text-headline-sm font-bold text-on-surface">Deskripsi Kegiatan</h2>
                            <p class="mt-2 text-body-lg leading-relaxed text-on-surface-secondary">
                                {{ $agenda['deskripsi'] }}
                            </p>
                        </div>

                        @if (! empty($agenda['rundown']))
                            <div class="border-t border-border pt-5">
                                <h2 class="font-headline text-headline-sm font-bold text-on-surface">Susunan Acara</h2>
                                <ul class="mt-3 space-y-2.5 text-body-md text-on-surface-secondary tabular-nums">
                                    @foreach ($agenda['rundown'] as $row)
                                        <li class="flex items-start gap-3">
                                            <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-accent" aria-hidden="true"></span>
                                            <span>{{ $row }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Panel Informasi Kanan --}}
            <aside class="lg:col-span-4">
                <div
                    x-data="{ copied: false }"
                    class="space-y-5 rounded-lg border border-border bg-surface-card p-6 shadow-card lg:sticky lg:top-24"
                >
                    <h2 class="border-b border-border pb-3 font-title text-title-md text-on-surface">Informasi Pelaksanaan</h2>

                    <dl class="space-y-4 text-body-sm tabular-nums">
                        <div>
                            <dt class="font-label text-label-sm uppercase tracking-wider text-on-surface-secondary">Jenis Agenda</dt>
                            <dd class="mt-0.5 font-semibold text-on-surface">{{ $agenda['jenis'] }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm uppercase tracking-wider text-on-surface-secondary">Hari &amp; Tanggal</dt>
                            <dd class="mt-0.5 font-semibold text-on-surface">{{ $tglLengkap }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm uppercase tracking-wider text-on-surface-secondary">Waktu</dt>
                            <dd class="mt-0.5 font-semibold text-on-surface">{{ $mulai }}–{{ $selesai }} WIB</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm uppercase tracking-wider text-on-surface-secondary">Lokasi</dt>
                            <dd class="mt-0.5 font-semibold text-on-surface">{{ $agenda['lokasi'] }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm uppercase tracking-wider text-on-surface-secondary">Pemateri / Narasumber</dt>
                            <dd class="mt-0.5 font-semibold text-on-surface">{{ $agenda['pemateri'] }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm uppercase tracking-wider text-on-surface-secondary">Kuota Peserta</dt>
                            <dd class="mt-0.5 font-semibold text-on-surface">{{ number_format($agenda['kuota'], 0, ',', '.') }} peserta</dd>
                        </div>
                    </dl>

                    <div class="space-y-2.5 border-t border-border pt-4">
                        @if (! empty($agenda['link']))
                            <a href="{{ $agenda['link'] }}" target="_blank" rel="noopener noreferrer" class="uia-btn-primary w-full">
                                <span>Tautan Pendaftaran / Streaming</span>
                                <span aria-hidden="true">↗</span>
                            </a>
                        @endif

                        <button
                            type="button"
                            @click="navigator.clipboard?.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)"
                            class="uia-btn-outline w-full"
                        >
                            <span x-show="!copied">Salin Tautan Agenda</span>
                            <span x-show="copied" x-cloak class="text-primary">Tautan Berhasil Disalin</span>
                        </button>

                        <a href="{{ route('agenda.index') }}" class="block pt-1 text-center font-label text-label-md text-primary hover:text-primary-hover">
                            ← Kembali ke Daftar Agenda
                        </a>
                    </div>
                </div>
            </aside>
        </div>

        {{-- Agenda Terkait --}}
        @if ($related->isNotEmpty())
            <div class="uia-container mt-14 space-y-6 border-t border-border pt-12">
                <x-section-heading eyebrow="Jadwal Lainnya" title="Agenda Terkait" />
                <div class="grid grid-cols-1 gap-5 md:grid-cols-3 lg:gap-6">
                    @foreach ($related as $rel)
                        <x-card.agenda :item="$rel" variant="compact" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
