@extends('layouts.public')

@section('title', 'Program Studi')
@section('description', 'Daftar program studi unggulan Universitas Islam Al-Hikmah lengkap dengan jenjang dan akreditasi.')

@section('content')
    <section class="relative overflow-hidden bg-primary py-10 text-white sm:py-12">
        <x-watermark size="lg" position="top-right" opacity="opacity-[0.06]" />
        <div class="uia-container relative z-10 space-y-2.5">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-label-sm text-white/75">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-white">Program Studi</span>
            </nav>
            <h1 class="font-display text-display-lg-mobile font-bold text-white sm:text-headline-lg">
                Program Studi
            </h1>
            <p class="max-w-2xl text-body-md text-white/85">
                Pilihan program studi integratif yang memadukan keunggulan keilmuan Islam dengan kebutuhan dunia profesional.
            </p>
        </div>
    </section>

    <section class="py-10 sm:py-14">
        <div class="uia-container space-y-8">
            <form method="GET" action="{{ route('prodi.index') }}" class="flex flex-wrap items-center gap-3 rounded-lg border border-border bg-surface-card p-4 shadow-card">
                <select name="jenjang" onchange="this.form.submit()" aria-label="Filter jenjang" class="uia-select w-full sm:w-44">
                    <option value="">Semua Jenjang</option>
                    @foreach (['D4', 'S1', 'S2'] as $j)
                        <option value="{{ $j }}" @selected($filters['jenjang'] === $j)>Jenjang {{ $j }}</option>
                    @endforeach
                </select>

                <select name="akreditasi" onchange="this.form.submit()" aria-label="Filter akreditasi" class="uia-select w-full sm:w-48">
                    <option value="">Semua Akreditasi</option>
                    @foreach ($accreditations as $acc)
                        <option value="{{ $acc }}" @selected($filters['akreditasi'] === $acc)>Akreditasi {{ $acc }}</option>
                    @endforeach
                </select>

                @if ($filters['jenjang'] !== '' || $filters['akreditasi'] !== '')
                    <a href="{{ route('prodi.index') }}" class="uia-btn-outline px-4 py-2 text-label-md">Reset</a>
                @endif
            </form>

            @if ($programs->isEmpty())
                <x-empty-state
                    title="Program Studi Tidak Ditemukan"
                    description="Tidak ada program studi yang sesuai dengan filter pilihan Anda."
                >
                    <a href="{{ route('prodi.index') }}" class="uia-btn-primary">Tampilkan Semua</a>
                </x-empty-state>
            @else
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                    @foreach ($programs as $program)
                        <x-card.prodi :item="$program" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
