@props([
    'href' => '#',
    'active' => false,
    'badge' => null,
])

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'group flex items-center justify-between gap-2.5 rounded-control px-3 py-2.5 font-label text-label-lg transition-colors ease-state-change ' .
            ($active
                ? 'bg-white/15 text-white ring-1 ring-inset ring-accent/40'
                : 'text-white/80 hover:bg-white/10 hover:text-white'),
    ]) }}
>
    <span class="flex min-w-0 items-center gap-3">
        @if (isset($icon))
            <span class="shrink-0 {{ $active ? 'text-accent' : 'text-white/70 group-hover:text-white' }}" aria-hidden="true">
                {{ $icon }}
            </span>
        @endif
        <span class="truncate">{{ $slot }}</span>
    </span>

    @if ($badge)
        <span class="shrink-0 whitespace-nowrap rounded-full bg-accent px-2 py-0.5 text-[11px] font-semibold leading-tight text-on-accent">
            {{ $badge }}
        </span>
    @endif
</a>
