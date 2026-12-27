@props([
    'setting' => null,
])

@php
    $data = $setting ?? ($siteSetting ?? null);
    $telepon = data_get($data, 'telepon') ?: '(021) 7452-8810';
    $email = data_get($data, 'email') ?: 'humas@uia.ac.id';
    $jamLayanan = data_get($data, 'jam_layanan') ?: 'Sen–Jum, 08.00–16.00 WIB';
    $facebook = data_get($data, 'facebook');
    $instagram = data_get($data, 'instagram');
    $youtube = data_get($data, 'youtube');
@endphp

<div {{ $attributes->merge(['class' => 'bg-primary text-white']) }}>
    <div class="uia-container flex flex-wrap items-center justify-between gap-2 py-2 text-label-sm">
        {{-- Informasi kontak & jam layanan --}}
        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-white/90 tabular-nums">
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $telepon) }}" class="inline-flex items-center gap-1.5 transition-colors hover:text-accent">
                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                </svg>
                <span>{{ $telepon }}</span>
            </a>

            <span class="hidden text-white/35 sm:inline" aria-hidden="true">•</span>

            <a href="mailto:{{ $email }}" class="inline-flex items-center gap-1.5 transition-colors hover:text-accent">
                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                </svg>
                <span>{{ $email }}</span>
            </a>

            <span class="hidden text-white/35 md:inline" aria-hidden="true">•</span>

            <span class="hidden items-center gap-1.5 md:inline-flex">
                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span>{{ $jamLayanan }}</span>
            </span>
        </div>

        {{-- Tautan media sosial --}}
        @if ($facebook || $instagram || $youtube)
            <div class="flex items-center gap-3 text-white/85">
                @if ($facebook)
                    <a href="{{ $facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook Universitas Islam Al-Hikmah" class="transition-colors hover:text-accent">
                        <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13V9.5c0-.28.22-.5.5-.5Z" />
                        </svg>
                    </a>
                @endif
                @if ($instagram)
                    <a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram Universitas Islam Al-Hikmah" class="transition-colors hover:text-accent">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r="0.75" fill="currentColor" stroke="none" />
                        </svg>
                    </a>
                @endif
                @if ($youtube)
                    <a href="{{ $youtube }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube Universitas Islam Al-Hikmah" class="transition-colors hover:text-accent">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M21.58 7.19a2.51 2.51 0 0 0-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.81.42a2.51 2.51 0 0 0-1.77 1.77A26.1 26.1 0 0 0 2 12a26.1 26.1 0 0 0 .42 4.81 2.51 2.51 0 0 0 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.81-.42a2.51 2.51 0 0 0 1.77-1.77A26.1 26.1 0 0 0 22 12a26.1 26.1 0 0 0-.42-4.81ZM10 15V9l5.2 3L10 15Z" />
                        </svg>
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
