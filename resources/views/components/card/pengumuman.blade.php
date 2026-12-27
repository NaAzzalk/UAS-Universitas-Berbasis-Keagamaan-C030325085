@props([
    'item' => null,
    'title' => null,
    'date' => null,
    'summary' => null,
    'attachment' => null,
    'href' => '#',
])

@php
    $judul = $title ?? data_get($item, 'judul', '');
    $ringkasan = $summary ?? data_get($item, 'isi', '');
    $lampiran = $attachment ?? data_get($item, 'lampiran');
    $rawDate = $date ?? data_get($item, 'tanggal_terbit');
    $formattedDate = $rawDate instanceof \DateTimeInterface
        ? \Illuminate\Support\Carbon::instance($rawDate)->locale('id')->translatedFormat('d M Y')
        : (is_string($rawDate) && $rawDate !== '' ? \Illuminate\Support\Carbon::parse($rawDate)->locale('id')->translatedFormat('d M Y') : null);
    $link = $href !== '#'
        ? $href
        : (data_get($item, 'slug') && Route::has('pengumuman.show') ? route('pengumuman.show', data_get($item, 'slug')) : '#');
    $attachmentUrl = $lampiran
        ? (str_starts_with($lampiran, 'http') ? $lampiran : asset('storage/' . ltrim($lampiran, '/')))
        : null;
@endphp

<article {{ $attributes->merge(['class' => 'group flex items-start justify-between gap-3 py-3.5 first:pt-0 last:pb-0']) }}>
    <a href="{{ $link }}" class="min-w-0 flex-1 space-y-1">
        @if ($formattedDate)
            <p class="text-label-sm text-on-surface-secondary tabular-nums">{{ $formattedDate }}</p>
        @endif

        <h3 class="font-title text-title-sm leading-snug text-on-surface transition-colors group-hover:text-primary line-clamp-2">
            {{ $judul }}
        </h3>

        @if ($ringkasan && ! $item)
            <p class="text-body-sm text-on-surface-secondary line-clamp-2">{{ $ringkasan }}</p>
        @endif
    </a>

    @if ($attachmentUrl)
        <a
            href="{{ $attachmentUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            title="Unduh lampiran"
            aria-label="Unduh lampiran {{ $judul }}"
            class="mt-1 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-control bg-rose-50 text-danger transition-colors hover:bg-danger hover:text-white"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
            </svg>
        </a>
    @endif
</article>
