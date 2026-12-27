@extends('layouts.public')

@section('title', 'Berita Kampus')
@section('description', 'Kabar terbaru, prestasi, riset, dan kegiatan akademik Universitas Islam Al-Hikmah.')

@section('content')
    <section class="relative overflow-hidden bg-primary py-10 text-white sm:py-12">
        <x-watermark size="lg" position="top-right" opacity="opacity-[0.06]" />
        <div class="uia-container relative z-10 space-y-2.5">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-label-sm text-white/75">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-white">Berita</span>
            </nav>
            <h1 class="font-display text-display-lg-mobile font-bold text-white sm:text-headline-lg">
                Berita &amp; Kabar Kampus
            </h1>
            <p class="max-w-2xl text-body-md text-white/85">
                Informasi terkini seputar pencapaian akademik, kerja sama strategis, dan dinamika kemahasiswaan UIA.
            </p>
        </div>
    </section>

    <section class="py-10 sm:py-14">
        <div class="uia-container space-y-8">
            <form method="GET" action="{{ route('berita.index') }}" class="flex flex-col gap-3 rounded-lg border border-border bg-surface-card p-4 shadow-card sm:flex-row sm:items-center">
                <input
                    type="search"
                    name="q"
                    value="{{ $filters['q'] }}"
                    placeholder="Cari berita kampus..."
                    aria-label="Cari berita"
                    class="uia-input flex-1"
                >
                <select name="kategori" onchange="this.form.submit()" aria-label="Kategori berita" class="uia-select sm:w-48">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($filters['kategori'] === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <div class="flex items-center gap-2">
                    <button type="submit" class="uia-btn-primary px-5 py-2.5 text-label-md">Cari</button>
                    @if ($filters['q'] !== '' || $filters['kategori'] !== '')
                        <a href="{{ route('berita.index') }}" class="uia-btn-outline px-4 py-2.5 text-label-md">Reset</a>
                    @endif
                </div>
            </form>

            @if ($news->isEmpty())
                <x-empty-state
                    title="Berita Tidak Ditemukan"
                    description="Tidak ada artikel berita yang cocok dengan pencarian Anda."
                >
                    <a href="{{ route('berita.index') }}" class="uia-btn-primary">Lihat Semua Berita</a>
                </x-empty-state>
            @else
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                    @foreach ($news as $article)
                        <x-card.berita :item="$article" />
                    @endforeach
                </div>

                @if ($news->hasPages())
                    <div class="flex justify-center pt-2">
                        {{ $news->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
