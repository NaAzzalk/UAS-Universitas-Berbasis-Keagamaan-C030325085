<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Portal — Universitas Islam Al-Hikmah</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative flex min-h-full items-center justify-center overflow-hidden bg-surface px-4 py-10 text-on-surface antialiased">
    {{-- Latar belakang aksen atas --}}
    <div class="pointer-events-none absolute inset-x-0 top-0 h-60 overflow-hidden bg-primary">
        <x-watermark size="lg" position="top-right" opacity="opacity-[0.06]" />
        <x-watermark size="sm" position="bottom-left" opacity="opacity-[0.05]" />
    </div>

    <main class="relative z-10 w-full max-w-md space-y-5">
        <div class="text-center text-white">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-md bg-white/15 text-accent backdrop-blur-sm" aria-hidden="true">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <rect x="6" y="6" width="12" height="12" rx="1" />
                        <rect x="6" y="6" width="12" height="12" rx="1" transform="rotate(45 12 12)" />
                        <circle cx="12" cy="12" r="2.2" fill="currentColor" stroke="none" />
                    </svg>
                </span>
                <div class="text-left leading-tight">
                    <span class="block font-headline text-title-md font-bold text-white">Universitas Islam Al-Hikmah</span>
                    <span class="block text-label-sm text-white/80">Portal Pengelola &amp; Sivitas</span>
                </div>
            </a>
        </div>

        <div class="rounded-lg border border-border bg-surface-card p-6 shadow-toolbar sm:p-8">
            <div class="mb-6 space-y-1">
                <h1 class="font-headline text-headline-sm font-bold text-on-surface">Masuk ke Akun Anda</h1>
                <p class="text-body-sm text-on-surface-secondary">
                    Silakan gunakan alamat email dan kata sandi resmi Anda untuk mengakses portal.
                </p>
            </div>

            <x-flash-alert class="mb-4" />

            @if ($errors->any())
                <div role="alert" class="mb-4 rounded-md border border-danger/25 bg-rose-50 px-4 py-3 text-body-sm text-danger">
                    <p class="font-medium">{{ $errors->first() }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <label for="email" class="block font-label text-label-md text-on-surface">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="nama@uia.ac.id"
                        class="uia-input"
                    >
                </div>

                <div x-data="{ showPassword: false }" class="space-y-1.5">
                    <label for="password" class="block font-label text-label-md text-on-surface">Kata Sandi</label>
                    <div class="relative">
                        <input
                            id="password"
                            :type="showPassword ? 'text' : 'password'"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="uia-input pr-11"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            class="absolute top-1/2 right-3 -translate-y-1/2 rounded p-1 text-on-surface-secondary transition-colors hover:text-primary"
                        >
                            <svg x-show="!showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-2 pt-1">
                    <label class="inline-flex cursor-pointer items-center gap-2 text-body-sm text-on-surface-secondary">
                        <input
                            type="checkbox"
                            name="remember"
                            class="h-4 w-4 rounded border-border text-primary focus:ring-primary/30"
                        >
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="uia-btn-primary w-full py-2.5">
                    Masuk Portal
                </button>
            </form>

            <div class="mt-6 border-t border-border pt-4 text-center">
                <a href="{{ route('home') }}" class="font-label text-label-md text-primary hover:text-primary-hover">
                    ← Kembali ke Beranda Portal
                </a>
            </div>
        </div>
    </main>
</body>
</html>
