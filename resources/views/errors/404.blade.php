@php
    $homeUrl = Route::has('home') ? route('home') : url('/');
    $agendaUrl = Route::has('agenda.index') ? route('agenda.index') : url('/agenda');
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan — Universitas Islam Al-Hikmah</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative flex min-h-full items-center justify-center overflow-hidden bg-surface px-4 py-12 text-on-surface antialiased">
    {{-- Latar belakang aksen halus --}}
    <div class="pointer-events-none absolute inset-x-0 top-0 h-56 overflow-hidden bg-primary">
        <x-watermark size="lg" position="top-right" opacity="opacity-[0.06]" />
        <x-watermark size="sm" position="bottom-left" opacity="opacity-[0.05]" />
    </div>

    <main class="relative z-10 w-full max-w-lg rounded-lg border border-border bg-surface-card p-8 text-center shadow-toolbar sm:p-10">
        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-soft-gold text-accent">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
        </div>

        <p class="font-label text-label-md uppercase tracking-widest text-accent tabular-nums">Galat 404</p>
        <h1 class="mt-2 font-headline text-headline-lg-mobile font-bold text-primary sm:text-headline-md">
            Halaman Tidak Ditemukan
        </h1>
        <p class="mt-3 text-body-md text-on-surface-secondary">
            Halaman yang Anda cari tidak tersedia, telah dipindahkan, atau alamat URL yang dimasukkan kurang tepat. Silakan kembali ke beranda atau jelajahi jadwal kegiatan kampus.
        </p>

        <div class="mt-7 flex flex-col justify-center gap-2.5 sm:flex-row">
            <a href="{{ $homeUrl }}" class="uia-btn-primary">
                Kembali ke Beranda
            </a>
            <a href="{{ $agendaUrl }}" class="uia-btn-outline">
                Lihat Agenda Kajian
            </a>
        </div>
    </main>
</body>
</html>
