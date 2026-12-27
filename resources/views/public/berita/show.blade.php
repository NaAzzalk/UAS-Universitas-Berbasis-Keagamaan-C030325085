@extends('layouts.public')

@section('title', $article['judul'])
@section('description', $article['ringkasan'])

@php
    $tgl = \Illuminate\Support\Carbon::parse($article['tanggal_terbit'])->locale('id')->translatedFormat('d F Y');
@endphp

@section('content')
    <section class="relative overflow-hidden bg-primary py-10 text-white sm:py-12">
        <x-watermark size="lg" position="top-right" opacity="opacity-[0.06]" />
        <div class="uia-container relative z-10 space-y-3">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-label-sm text-white/75">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('berita.index') }}" class="hover:text-white">Berita</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-white">Detail</span>
            </nav>

            <x-badge-status status="baru" :label="$article['kategori']" />
            <h1 class="max-w-3xl font-display text-display-lg-mobile font-bold text-white sm:text-headline-lg">
                {{ $article['judul'] }}
            </h1>
            <p class="text-body-sm text-white/80 tabular-nums">
                {{ $tgl }} • Ditulis oleh {{ $article['penulis'] }}
            </p>
        </div>
    </section>

    <article class="py-10 sm:py-14">
        <div class="uia-container max-w-4xl space-y-6">
            <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
                <img
                    src="{{ $article['gambar_sampul'] }}"
                    alt="{{ $article['judul'] }}"
                    class="aspect-video w-full object-cover"
                >
                <div class="space-y-4 p-6 text-body-lg leading-relaxed text-on-surface-secondary sm:p-10">
                    <p class="font-semibold text-on-surface">{{ $article['ringkasan'] }}</p>
                    @foreach ($article['isi'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            <div>
                <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:text-primary-hover">
                    ← Kembali ke Daftar Berita
                </a>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <div class="uia-container mt-14 space-y-6 border-t border-border pt-12">
                <x-section-heading eyebrow="Baca Juga" title="Berita Lainnya" />
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 lg:gap-6">
                    @foreach ($related as $item)
                        <x-card.berita :item="$item" />
                    @endforeach
                </div>
            </div>
        @endif
    </article>
@endsection
