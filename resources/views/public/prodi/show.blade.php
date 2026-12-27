@extends('layouts.public')

@section('title', 'Program Studi ' . $program['nama'])
@section('description', $program['deskripsi'])

@section('content')
    <section class="relative overflow-hidden bg-primary py-10 text-white sm:py-12">
        <x-watermark size="lg" position="top-right" opacity="opacity-[0.06]" />
        <div class="uia-container relative z-10 space-y-3">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-label-sm text-white/75">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('prodi.index') }}" class="hover:text-white">Program Studi</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-white">{{ $program['nama'] }}</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                <x-badge-status :status="$program['jenjang']" :label="$program['jenjang']" />
                <x-badge-status :status="$program['akreditasi']" :label="'Akreditasi ' . $program['akreditasi']" />
            </div>

            <h1 class="font-display text-display-lg-mobile font-bold text-white sm:text-headline-lg">
                {{ $program['nama'] }}
            </h1>
            <p class="text-body-md text-white/85">{{ $program['fakultas'] }}</p>
        </div>
    </section>

    <section class="py-10 sm:py-14">
        <div class="uia-container grid grid-cols-1 gap-8 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-8">
                <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
                    <img
                        src="{{ $program['gambar'] }}"
                        alt="Program Studi {{ $program['nama'] }}"
                        class="aspect-video w-full object-cover"
                    >
                    <div class="space-y-5 p-6 sm:p-8">
                        <div>
                            <h2 class="font-headline text-headline-sm font-bold text-on-surface">Profil Singkat</h2>
                            <p class="mt-2 text-body-lg leading-relaxed text-on-surface-secondary">
                                {{ $program['deskripsi'] }}
                            </p>
                        </div>

                        @if (! empty($program['prospek']))
                            <div class="border-t border-border pt-5">
                                <h2 class="font-headline text-headline-sm font-bold text-on-surface">Prospek Karier Lulusan</h2>
                                <div class="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                    @foreach ($program['prospek'] as $karir)
                                        <div class="flex items-center gap-2.5 rounded-control bg-soft-emerald/60 px-3.5 py-2.5 text-body-sm font-medium text-primary">
                                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                            </svg>
                                            <span>{{ $karir }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-4">
                <div class="space-y-4 rounded-lg border border-border bg-surface-card p-6 shadow-card lg:sticky lg:top-24">
                    <h2 class="border-b border-border pb-3 font-title text-title-md text-on-surface">Ringkasan Program</h2>
                    <dl class="space-y-4 text-body-sm">
                        <div>
                            <dt class="font-label text-label-sm uppercase tracking-wider text-on-surface-secondary">Fakultas</dt>
                            <dd class="mt-0.5 font-semibold text-on-surface">{{ $program['fakultas'] }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm uppercase tracking-wider text-on-surface-secondary">Jenjang</dt>
                            <dd class="mt-0.5 font-semibold text-on-surface">{{ $program['jenjang'] }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm uppercase tracking-wider text-on-surface-secondary">Akreditasi</dt>
                            <dd class="mt-1"><x-badge-status :status="$program['akreditasi']" :label="$program['akreditasi']" /></dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm uppercase tracking-wider text-on-surface-secondary">Ketua Program Studi</dt>
                            <dd class="mt-0.5 font-semibold text-on-surface">{{ $program['nama_ketua_prodi'] }}</dd>
                        </div>
                    </dl>

                    <div class="border-t border-border pt-4">
                        <a href="{{ route('prodi.index') }}" class="uia-btn-outline w-full">
                            ← Lihat Semua Program Studi
                        </a>
                    </div>
                </div>
            </aside>
        </div>

        @if ($others->isNotEmpty())
            <div class="uia-container mt-14 space-y-6 border-t border-border pt-12">
                <x-section-heading eyebrow="Pilihan Lainnya" title="Program Studi Lainnya" />
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 lg:gap-6">
                    @foreach ($others as $other)
                        <x-card.prodi :item="$other" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
