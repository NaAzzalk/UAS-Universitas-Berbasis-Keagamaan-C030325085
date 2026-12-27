@php
    $homeUrl = Route::has('home') ? route('home') : url('/');
    $adminUrl = Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin');
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak — Universitas Islam Al-Hikmah</title>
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
        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-rose-50 text-danger">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
        </div>

        <p class="font-label text-label-md uppercase tracking-widest text-accent tabular-nums">Galat 403</p>
        <h1 class="mt-2 font-headline text-headline-lg-mobile font-bold text-primary sm:text-headline-md">
            Akses Ditolak
        </h1>
        <p class="mt-3 text-body-md text-on-surface-secondary">
            Mohon maaf, akun Anda tidak memiliki izin untuk mengakses halaman ini. Jika Anda merasa ini adalah kekeliruan, silakan hubungi administrator portal Universitas Islam Al-Hikmah.
        </p>

        <div class="mt-7 flex flex-col justify-center gap-2.5 sm:flex-row">
            <a href="{{ $homeUrl }}" class="uia-btn-primary">
                Kembali ke Beranda
            </a>
            @auth
                <a href="{{ $adminUrl }}" class="uia-btn-outline">
                    Ke Panel Admin
                </a>
            @endauth
        </div>
    </main>
</body>
</html>
