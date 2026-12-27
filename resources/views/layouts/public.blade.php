@props([
    'title' => null,
    'description' => 'Portal Resmi Universitas Islam Al-Hikmah — Membina Ilmu, Meneguhkan Adab, Mencerahkan Peradaban.',
    'setting' => null,
    'systemLinks' => [],
])

@php
    $data = $setting ?? ($siteSetting ?? null);
    $siteName = data_get($data, 'nama_institusi') ?: 'Universitas Islam Al-Hikmah';
    $pageTitle = $title
        ? "{$title} — {$siteName}"
        : (View::hasSection('title') ? trim($__env->yieldContent('title')) . " — {$siteName}" : $siteName);
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ View::hasSection('description') ? trim($__env->yieldContent('description')) : $description }}">

    <title>{{ $pageTitle }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="flex min-h-full flex-col bg-surface text-on-surface antialiased">
    {{-- Tautan lewati navigasi untuk aksesibilitas --}}
    <a
        href="#konten-utama"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-control focus:bg-primary focus:px-4 focus:py-2 focus:font-label focus:text-label-md focus:text-white focus:shadow-lg"
    >
        Lewati ke konten utama
    </a>

    {{-- Topbar informasi kampus --}}
    <x-topbar :setting="$data" />

    {{-- Navbar sticky & drawer mobile --}}
    <x-navbar :setting="$data" />

    {{-- Notifikasi flash global --}}
    @if (session()->hasAny(['success', 'error', 'warning', 'info', 'status']))
        <div class="uia-container pt-4">
            <x-flash-alert />
        </div>
    @endif

    {{-- Konten halaman --}}
    <main id="konten-utama" class="flex-1">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    {{-- Footer 4 kolom --}}
    <x-footer :setting="$data" :system-links="$systemLinks" />

    @stack('scripts')
</body>
</html>
