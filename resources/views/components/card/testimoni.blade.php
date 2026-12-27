@props([
    'item' => null,
    'name' => null,
    'role' => null,
    'quote' => null,
    'photo' => null,
])

@php
    $nama = $name ?? data_get($item, 'nama', '');
    $asal = $role ?? data_get($item, 'asal_status', '');
    $kutipan = $quote ?? data_get($item, 'isi_testimoni', '');
    $rawPhoto = $photo ?? data_get($item, 'foto');
    $photoUrl = $rawPhoto
        ? (str_starts_with($rawPhoto, 'http') || str_starts_with($rawPhoto, 'data:') ? $rawPhoto : asset('storage/' . ltrim($rawPhoto, '/')))
        : null;
    $initials = collect(explode(' ', trim($nama)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'U';
@endphp

<figure {{ $attributes->merge(['class' => 'flex h-full flex-col justify-between gap-5 rounded-lg border border-border bg-surface-card p-6 shadow-card']) }}>
    <div class="space-y-3">
        <span class="block font-headline text-4xl leading-none text-accent select-none" aria-hidden="true">“</span>
        <blockquote class="font-headline text-body-md italic leading-relaxed text-on-surface-secondary">
            {{ $kutipan }}
        </blockquote>
    </div>

    <figcaption class="flex items-center gap-3 border-t border-border/70 pt-4">
        @if ($photoUrl)
            <img
                src="{{ $photoUrl }}"
                alt="Foto {{ $nama }}"
                loading="lazy"
                class="h-11 w-11 shrink-0 rounded-full border border-accent/30 object-cover"
            >
        @else
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-soft-emerald font-label text-label-md text-primary" aria-hidden="true">
                {{ $initials }}
            </span>
        @endif

        <div class="min-w-0">
            <p class="truncate font-title text-title-sm text-on-surface">{{ $nama }}</p>
            @if ($asal)
                <p class="truncate text-label-sm text-on-surface-secondary">{{ $asal }}</p>
            @endif
        </div>
    </figcaption>
</figure>
