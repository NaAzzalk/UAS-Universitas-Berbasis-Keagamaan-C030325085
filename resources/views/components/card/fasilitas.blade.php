@props([
    'item' => null,
    'name' => null,
    'description' => null,
    'image' => null,
])

@php
    $nama = $name ?? data_get($item, 'nama', '');
    $deskripsi = $description ?? data_get($item, 'deskripsi', '');
    $rawImage = $image ?? data_get($item, 'gambar');
    $imageUrl = $rawImage
        ? (str_starts_with($rawImage, 'http') || str_starts_with($rawImage, 'data:') ? $rawImage : asset('storage/' . ltrim($rawImage, '/')))
        : null;
@endphp

<article {{ $attributes->merge(['class' => 'group relative aspect-[4/3] overflow-hidden rounded-lg border border-border bg-primary shadow-card']) }}>
    @if ($imageUrl)
        <img
            src="{{ $imageUrl }}"
            alt="{{ $nama }}"
            loading="lazy"
            class="h-full w-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-[1.04]"
        >
    @else
        <x-watermark size="sm" position="center" opacity="opacity-[0.08]" />
    @endif

    {{-- Overlay gradasi gelap untuk keterbacaan judul putih --}}
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/25 to-transparent" aria-hidden="true"></div>

    <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5">
        <h3 class="font-title text-title-sm leading-snug text-white sm:text-title-md">
            {{ $nama }}
        </h3>
        @if ($deskripsi)
            <p class="mt-1 hidden text-body-sm text-white/80 line-clamp-2 sm:block">
                {{ $deskripsi }}
            </p>
        @endif
    </div>
</article>
